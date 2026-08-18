<?php

namespace App\Controllers;

use App\Models\EncryptionHistory;
use App\Services\EncryptionService;
use Exception;

class EncryptionController extends Controller
{
    private array $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'jpg', 'jpeg', 'png', 'zip'];
    private int $maxFileSize = 50 * 1024 * 1024; // 50 MB

    public function create()
    {
        $this->requireLogin();
        $this->render('encrypt');
    }

    public function store()
    {
        $this->requireLogin();

        $password = $_POST['password'] ?? '';
        $password_confirmation = $_POST['password_confirmation'] ?? '';
        $file = $_FILES['file'] ?? null;

        if (strlen($password) < 8 || $password !== $password_confirmation) {
            $_SESSION['flash_error'] = "Password must be at least 8 characters and match the confirmation.";
            $this->redirect('/encrypt');
        }

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = "File upload failed or empty.";
            $this->redirect('/encrypt');
        }

        if ($file['size'] > $this->maxFileSize) {
            $_SESSION['flash_error'] = "File exceeds 50MB limit.";
            $this->redirect('/encrypt');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExtensions)) {
            $_SESSION['flash_error'] = "File extension not allowed.";
            $this->redirect('/encrypt');
        }

        $service = new EncryptionService();
        
        $historyData = [
            'user_id' => $_SESSION['user_id'],
            'original_filename' => $file['name'],
            'file_size' => $file['size'],
            'mime_type' => $file['type'],
            'operation' => 'ENCRYPT',
            'status' => 'FAILED',
        ];

        try {
            $result = $service->encrypt($file, $password);
            
            // Generate UUID for internal filename
            $uuid = bin2hex(random_bytes(16));
            $storedFilename = $uuid . '.enc';
            
            // Save to storage
            $storagePath = __DIR__ . '/../../storage/app/secure-documents/encrypted/' . $_SESSION['user_id'];
            if (!is_dir($storagePath)) {
                mkdir($storagePath, 0777, true);
            }
            
            file_put_contents($storagePath . '/' . $storedFilename, $result['package']);

            // Update History
            $historyData['status'] = 'SUCCESS';
            $historyData['stored_filename'] = $storedFilename;
            $historyData['algorithm'] = $result['algorithm'];
            $historyData['mode'] = $result['mode'];
            $historyData['file_size'] = $result['size']; // Encrypted size
            
            EncryptionHistory::create($historyData);

            $_SESSION['flash_success'] = "Document encrypted successfully.";
            $this->redirect('/history');

        } catch (Exception $e) {
            $historyData['stored_filename'] = '';
            $historyData['error_message'] = $e->getMessage();
            EncryptionHistory::create($historyData);

            $_SESSION['flash_error'] = "Unable to encrypt document: " . $e->getMessage();
            $this->redirect('/encrypt');
        }
    }

    public function download(int $id)
    {
        $this->requireLogin();
        $history = EncryptionHistory::findById($id, $_SESSION['user_id']);
        
        if (!$history || $history['operation'] !== 'ENCRYPT' || $history['status'] !== 'SUCCESS') {
            http_response_code(404);
            die("File not found.");
        }

        $filePath = __DIR__ . '/../../storage/app/secure-documents/encrypted/' . $_SESSION['user_id'] . '/' . $history['stored_filename'];
        if (!file_exists($filePath)) {
            http_response_code(404);
            die("File not found on disk.");
        }

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $history['original_filename'] . '.enc"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filePath));
        
        readfile($filePath);
        exit;
    }
}
