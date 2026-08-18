# SecureDoc

Aplikasi web untuk mengenkripsi dan mendekripsi dokumen digital menggunakan algoritma AES-128-GCM. Proyek ini dibangun menggunakan **Native PHP** dan MySQL, didesain untuk keperluan pembelajaran mata kuliah Kriptografi.

## Fitur
- Authentication (Register/Login).
- Enkripsi dokumen (hingga 50 MB) menggunakan **AES-128-GCM**.
- Key Derivation Function (KDF) menggunakan **PBKDF2-HMAC-SHA256**.
- Dekripsi dokumen asli.
- Pencegahan modifikasi ciphertext menggunakan **Authentication Tag**.
- Riwayat aktivitas enkripsi dan dekripsi.
- Halaman Edukasi mengenai cara kerja AES-128 dan GCM.

## Requirements
- PHP >= 8.2 (dengan ekstensi OpenSSL, PDO MySQL terpasang).
- MySQL >= 8.
- Composer.

## Installation

1. **Install Dependencies**
   Jalankan perintah berikut untuk menghasilkan autoloader dari Composer:
   ```bash
   composer dump-autoload
   ```

2. **Database Configuration**
   Import file `database.sql` ke MySQL Anda:
   ```bash
   mysql -u root < database.sql
   ```
   Atau Anda dapat menggunakan tool seperti phpMyAdmin/HeidiSQL untuk membuat database `securedoc` dan menjalankan kueri yang ada di `database.sql`.

3. **Environment Setup**
   Konfigurasi file `.env` di root direktori project sesuai pengaturan database Anda.
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=securedoc
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Menjalankan Aplikasi**
   Jika menggunakan Laragon/XAMPP, arahkan document root server ke folder `public/`.
   Contoh URL jika menggunakan Laragon: `http://encrypt_app.test/`
   
   Atau gunakan PHP Built-in Server:
   ```bash
   cd public
   php -S localhost:8000
   ```
   Akses `http://localhost:8000` di browser.

## Arsitektur Kriptografi (Flow)

**Enkripsi:**
1. User memasukkan password dan memilih file.
2. `random_bytes()` menghasilkan **Salt** (16 bytes) dan **Nonce** (12 bytes).
3. `hash_pbkdf2()` memproses password + salt menjadi **128-bit AES Key**.
4. `openssl_encrypt` (mode `aes-128-gcm`) mengenkripsi plaintext, menghasilkan ciphertext dan **Authentication Tag**.
5. Paket JSON metadata (`.enc`) dibuat yang berisi base64 Salt, Nonce, Tag, dan Ciphertext.

**Dekripsi:**
1. File `.enc` di-upload beserta password.
2. Sistem mengekstrak Salt, Nonce, Tag, dan Ciphertext.
3. Kunci AES diturunkan menggunakan parameter yang sama.
4. `openssl_decrypt` digunakan untuk mengembalikan file asli. Jika Tag tidak valid (contoh: file `.enc` di-tamper) atau password salah, dekripsi otomatis digagalkan.

## Pengujian (Testing)
Terdapat script native PHP untuk menguji fungsionalitas kriptografi dasar:
```bash
php tests/CryptoTest.php
```
Test ini memvalidasi:
- `plaintext != ciphertext`
- `decrypt(encrypt(plaintext)) == plaintext`
- Kegagalan saat password salah.
- Kegagalan saat ciphertext diubah (Authentication Tag verification failed).
