<?php

namespace App\Services;

class KeyDerivationService
{
    /**
     * Derive a 128-bit AES key using PBKDF2-HMAC-SHA256
     * 
     * @param string $password
     * @param string $salt
     * @param int $iterations
     * @return string
     */
    public static function deriveKey(string $password, string $salt, int $iterations): string
    {
        $key = hash_pbkdf2(
            'sha256',
            $password,
            $salt,
            $iterations,
            32, // generate 32 bytes but we only need 16
            true // raw binary
        );

        // We need 128 bit key (16 bytes)
        return substr($key, 0, 16);
    }
}
