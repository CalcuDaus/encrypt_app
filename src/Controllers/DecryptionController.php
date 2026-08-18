<?php

namespace App\Controllers;

use App\Models\EncryptionHistory;
use App\Services\EncryptionService;
use Exception;

class DecryptionController extends Controller
{
    private int $maxFileSize = 50 * 1024 * 1024; // 50 MB

    public function create()
    {
        $this->requireLogin();
        $this->render('decrypt');
    }

    public function store()
    {
        $this->requireLogin();

        $password = $_POST['password'] ?? '';
        $file = $_FILES['file'] ?? null;

        if (empty($password)) {
            $_SESSION['flash_error'] = "Password is required.";
            $this->redirect('/decrypt');
        }

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = "File upload failed or empty.";
            $this->redirect('/decrypt');
        }

        if ($file['size'] > $this->maxFileSize) {
            $_SESSION['flash_error'] = "File exceeds 50MB limit.";
            $this->redirect('/decrypt');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'enc') {
            $_SESSION['flash_error'] = "Must provide a valid .enc file.";
            $this->redirect('/decrypt');
        }

        $service = new EncryptionService();
        
        $historyData = [
            'user_id' => $_SESSION['user_id'],
            'original_filename' => $file['name'], // .enc name initially
            'file_size' => $file['size'],
            'mime_type' => $file['type'],
            'operation' => 'DECRYPT',
            'status' => 'FAILED',
            'stored_filename' => '',
        ];

        try {
            $jsonPackage = file_get_contents($file['tmp_name']);
            $result = $service->decrypt($jsonPackage, $password);
            
            // Update history with true original filename and size
            $historyData['original_filename'] = $result['original_name'];
            $historyData['mime_type'] = $result['mime_type'];
            
            // Generate UUID for internal filename for the decrypted file temp storage
            $uuid = bin2hex(random_bytes(16));
            $storedFilename = $uuid . '-' . $result['original_name'];
            
            // Save to decrypted storage
            $storagePath = __DIR__ . '/../../storage/app/secure-documents/decrypted/' . $_SESSION['user_id'];
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0777, true);
            }
            
            $fullPath = $storagePath . '/' . $storedFilename;
            file_put_contents($fullPath, $result['content']);

            $historyData['status'] = 'SUCCESS';
            $historyData['stored_filename'] = $storedFilename;
            $historyData['algorithm'] = $result['algorithm'];
            $historyData['mode'] = $result['mode'];
            $historyData['file_size'] = filesize($fullPath);
            
            EncryptionHistory::create($historyData);

            $_SESSION['flash_success'] = "Document decrypted successfully.";
            $this->redirect('/history');

        } catch (Exception $e) {
            $historyData['error_message'] = $e->getMessage();
            EncryptionHistory::create($historyData);

            $_SESSION['flash_error'] = $e->getMessage();
            $this->redirect('/decrypt');
        }
    }

    public function download(int $id)
    {
        $this->requireLogin();
        $history = EncryptionHistory::findById($id, $_SESSION['user_id']);
        
        if (!$history || $history['operation'] !== 'DECRYPT' || $history['status'] !== 'SUCCESS') {
            http_response_code(404);
            die("File not found.");
        }

        $filePath = __DIR__ . '/../../storage/app/secure-documents/decrypted/' . $_SESSION['user_id'] . '/' . $history['stored_filename'];
        if (!file_exists($filePath)) {
            http_response_code(404);
            die("File not found on disk.");
        }

        header('Content-Description: File Transfer');
        header('Content-Type: ' . $history['mime_type']);
        header('Content-Disposition: attachment; filename="' . $history['original_filename'] . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        
        readfile($filePath);
        
        // As per PRD (Section 25), delete after download if possible
        unlink($filePath);
        
        exit;
    }
}
