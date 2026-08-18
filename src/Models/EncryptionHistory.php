<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class EncryptionHistory
{
    public static function create(array $data): bool
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO encryption_histories 
            (user_id, original_filename, stored_filename, file_size, mime_type, algorithm, mode, operation, status, error_message) 
            VALUES 
            (:user_id, :original_filename, :stored_filename, :file_size, :mime_type, :algorithm, :mode, :operation, :status, :error_message)
        ");
        return $stmt->execute([
            'user_id' => $data['user_id'],
            'original_filename' => $data['original_filename'],
            'stored_filename' => $data['stored_filename'],
            'file_size' => $data['file_size'],
            'mime_type' => $data['mime_type'],
            'algorithm' => $data['algorithm'] ?? 'AES-128',
            'mode' => $data['mode'] ?? 'GCM',
            'operation' => $data['operation'],
            'status' => $data['status'],
            'error_message' => $data['error_message'] ?? null
        ]);
    }

    public static function getByUser(int $userId): array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM encryption_histories WHERE user_id = :user_id ORDER BY created_at DESC");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public static function findById(int $id, int $userId): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM encryption_histories WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId
        ]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
