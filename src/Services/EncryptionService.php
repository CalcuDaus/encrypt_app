<?php

namespace App\Services;

use Exception;

class EncryptionService
{
    private array $config;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../../config/securedoc.php';
    }

    /**
     * Encrypt a file
     */
    public function encrypt(array $fileInput, string $password): array
    {
        $content = file_get_contents($fileInput['tmp_name']);
        
        $salt = random_bytes($this->config['salt_length']);
        $nonce = random_bytes($this->config['nonce_length']);
        
        $key = KeyDerivationService::deriveKey($password, $salt, $this->config['iterations']);
        
        $tag = '';
        $aad = 'SecureDoc:v' . $this->config['version'];

        $ciphertext = openssl_encrypt(
            $content,
            $this->config['algorithm'],
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            $aad,
            $this->config['tag_length']
        );

        if ($ciphertext === false) {
            throw new Exception("Encryption failed");
        }

        $package = [
            "version" => $this->config['version'],
            "algorithm" => strtoupper($this->config['algorithm']),
            "kdf" => "PBKDF2-HMAC-SHA256",
            "iterations" => $this->config['iterations'],
            "salt" => base64_encode($salt),
            "nonce" => base64_encode($nonce),
            "tag" => base64_encode($tag),
            "original_name" => $fileInput['name'],
            "mime_type" => $fileInput['type'],
            "ciphertext" => base64_encode($ciphertext)
        ];

        $jsonPackage = json_encode($package);

        return [
            'package' => $jsonPackage,
            'original_name' => $fileInput['name'],
            'mime_type' => $fileInput['type'],
            'size' => strlen($jsonPackage),
            'algorithm' => 'AES-128',
            'mode' => 'GCM'
        ];
    }

    /**
     * Decrypt a file
     */
    public function decrypt(string $jsonPackage, string $password): array
    {
        $package = json_decode($jsonPackage, true);
        if (!$package || !isset($package['version']) || $package['version'] !== 1) {
            throw new Exception("Format package tidak valid atau versi tidak didukung.");
        }

        $salt = base64_decode($package['salt']);
        $nonce = base64_decode($package['nonce']);
        $tag = base64_decode($package['tag']);
        $ciphertext = base64_decode($package['ciphertext']);

        $key = KeyDerivationService::deriveKey($password, $salt, $package['iterations']);
        $aad = 'SecureDoc:v' . $package['version'];

        $plaintext = openssl_decrypt(
            $ciphertext,
            strtolower($package['algorithm']),
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            $aad
        );

        if ($plaintext === false) {
            throw new Exception("Password salah atau dokumen telah dimodifikasi/rusak.");
        }

        return [
            'content' => $plaintext,
            'original_name' => $package['original_name'],
            'mime_type' => $package['mime_type'],
            'algorithm' => 'AES-128',
            'mode' => 'GCM'
        ];
    }
}
