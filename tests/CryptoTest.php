<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\EncryptionService;

function assertEqual($expected, $actual, $message) {
    if ($expected !== $actual) {
        echo "❌ FAILED: $message (Expected: $expected, Got: $actual)\n";
        return false;
    }
    echo "✅ PASSED: $message\n";
    return true;
}

function assertNotEqual($expected, $actual, $message) {
    if ($expected === $actual) {
        echo "❌ FAILED: $message (Values should not be equal)\n";
        return false;
    }
    echo "✅ PASSED: $message\n";
    return true;
}

echo "Running Cryptography Tests...\n";
echo "=============================\n";

$service = new EncryptionService();

// Create temporary file
$tempFile = sys_get_temp_dir() . '/test.txt';
$plaintext = "Hello, this is a secret document for testing.";
file_put_contents($tempFile, $plaintext);

$fileInput = [
    'name' => 'test.txt',
    'type' => 'text/plain',
    'tmp_name' => $tempFile,
    'size' => filesize($tempFile)
];

$password = "SecretPassword123";

// Test 1: Encryption Success & Plaintext != Ciphertext
try {
    $encryptResult = $service->encrypt($fileInput, $password);
    echo "✅ PASSED: Encryption executed without error\n";
    
    $package = json_decode($encryptResult['package'], true);
    assertNotEqual($plaintext, base64_decode($package['ciphertext']), "Plaintext != Ciphertext");
} catch (Exception $e) {
    echo "❌ FAILED: Encryption threw an exception: " . $e->getMessage() . "\n";
}

// Test 2: Decrypt with correct password
try {
    $decryptResult = $service->decrypt($encryptResult['package'], $password);
    assertEqual($plaintext, $decryptResult['content'], "decrypt(encrypt(plaintext)) == plaintext");
} catch (Exception $e) {
    echo "❌ FAILED: Decryption with correct password threw exception: " . $e->getMessage() . "\n";
}

// Test 3: Decrypt with incorrect password
try {
    $service->decrypt($encryptResult['package'], "WrongPassword!");
    echo "❌ FAILED: Decryption with wrong password should throw exception\n";
} catch (Exception $e) {
    echo "✅ PASSED: Decryption with wrong password failed as expected\n";
}

// Test 4: Ciphertext tampering (Authentication Tag Verification)
try {
    $tamperedPackage = $package;
    $ciphertext = base64_decode($tamperedPackage['ciphertext']);
    // Modify 1 byte
    $ciphertext[0] = chr(ord($ciphertext[0]) ^ 0x01);
    $tamperedPackage['ciphertext'] = base64_encode($ciphertext);
    
    $service->decrypt(json_encode($tamperedPackage), $password);
    echo "❌ FAILED: Tampered ciphertext was accepted\n";
} catch (Exception $e) {
    echo "✅ PASSED: Tampered ciphertext was rejected (Authentication Failed)\n";
}

unlink($tempFile);
echo "=============================\n";
echo "Tests completed.\n";
