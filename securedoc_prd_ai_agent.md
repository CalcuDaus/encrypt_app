# PRD & Technical Specification

# SecureDoc --- Aplikasi Enkripsi Dokumen Digital Menggunakan AES-128

## 1. Ringkasan Proyek

**Nama aplikasi:** SecureDoc\
**Jenis:** Web Application\
**Tujuan:** Membuat aplikasi web untuk mengenkripsi dan mendekripsi
dokumen digital menggunakan algoritma AES-128.

Aplikasi ditujukan sebagai proyek mata kuliah Kriptografi. Selain
berfungsi sebagai aplikasi pengamanan file, aplikasi harus memiliki
struktur kode yang mudah dipelajari dan dijelaskan saat presentasi.

### Prinsip utama

1.  User dapat memilih dokumen.
2.  User memasukkan password.
3.  Password diproses menjadi AES-128 key menggunakan KDF.
4.  File dienkripsi menggunakan AES-128-GCM.
5.  Aplikasi menghasilkan file terenkripsi dengan ekstensi `.enc`.
6.  File `.enc` dapat didekripsi kembali menggunakan password yang
    benar.
7.  Password dan AES key tidak boleh disimpan dalam plaintext.
8.  Sistem harus dapat mendeteksi password salah atau ciphertext yang
    telah dimodifikasi.
9.  Sistem menyediakan riwayat aktivitas enkripsi/dekripsi.
10. Sistem menyediakan halaman edukasi mengenai AES-128.

------------------------------------------------------------------------

# 2. Tujuan Produk

## 2.1 Tujuan Utama

Membangun aplikasi web yang mendemonstrasikan penerapan kriptografi
simetris AES-128 untuk melindungi dokumen digital.

## 2.2 Tujuan Pembelajaran

Project harus membantu mahasiswa memahami:

-   Kriptografi simetris.
-   Plaintext dan ciphertext.
-   AES.
-   AES-128.
-   Key 128-bit.
-   Block cipher.
-   Mode operasi AES.
-   GCM.
-   IV/nonce.
-   Salt.
-   Key derivation.
-   Authentication tag.
-   Enkripsi dan dekripsi file.
-   Confidentiality dan integrity.
-   Pengujian sistem kriptografi.

------------------------------------------------------------------------

# 3. Teknologi

Gunakan stack berikut.

## Backend

-   PHP 8.2+
-   Laravel 12+
-   MySQL 8+
-   Composer

## Frontend

-   Blade
-   HTML5
-   CSS3
-   JavaScript
-   Bootstrap 5 atau Tailwind CSS

Pilih salah satu framework CSS dan gunakan secara konsisten.

## Cryptography

Gunakan library/extension PHP yang menyediakan AES melalui OpenSSL.

Preferensi:

``` php
openssl_encrypt()
openssl_decrypt()
random_bytes()
hash_pbkdf2()
```

Jangan mengimplementasikan AES dari nol untuk production logic. Fokus
project adalah penerapan algoritma AES-128 dalam aplikasi.

------------------------------------------------------------------------

# 4. Arsitektur Sistem

Gunakan pola MVC Laravel.

``` text
Browser
   |
   v
Routes
   |
   v
Controller
   |
   +----------------------+
   |                      |
   v                      v
Validation          EncryptionService
                          |
                          v
                     CryptoService
                          |
                          v
                     OpenSSL AES
                          |
                          v
                       Storage
                          |
                          v
                        MySQL
```

## Struktur utama

``` text
app/
├── Http/
│   └── Controllers/
│       ├── DashboardController.php
│       ├── EncryptionController.php
│       ├── DecryptionController.php
│       ├── HistoryController.php
│       └── EducationController.php
│
├── Services/
│   ├── EncryptionService.php
│   └── KeyDerivationService.php
│
├── Models/
│   ├── User.php
│   └── EncryptionHistory.php
│
resources/
└── views/
    ├── layouts/
    ├── dashboard.blade.php
    ├── encryption/
    ├── decryption/
    ├── history/
    └── education/

storage/
└── app/
    └── secure-documents/
        ├── encrypted/
        └── decrypted/
```

------------------------------------------------------------------------

# 5. Scope MVP

## In Scope

-   Login/register menggunakan Laravel authentication.
-   Dashboard.
-   Upload dokumen.
-   Enkripsi dokumen.
-   Dekripsi dokumen.
-   Download hasil.
-   Password-based key derivation.
-   AES-128-GCM.
-   Salt.
-   Nonce/IV.
-   Authentication tag.
-   File metadata.
-   Riwayat aktivitas.
-   Validasi file.
-   Error handling.
-   Halaman edukasi AES-128.
-   Unit/feature testing.

## Out of Scope

Jangan implementasikan pada versi pertama:

-   Cloud storage.
-   Multi-server storage.
-   Real-time collaboration.
-   Sharing encrypted document melalui user lain.
-   Public API.
-   Mobile application.
-   End-to-end messaging.
-   Hardware security module.
-   Digital signature.
-   RSA/ECC.
-   Multi-factor authentication.

------------------------------------------------------------------------

# 6. User Roles

Versi MVP cukup memiliki satu role:

## User

User dapat:

-   Login.
-   Logout.
-   Upload file.
-   Encrypt file.
-   Decrypt file.
-   Download hasil.
-   Melihat history miliknya.
-   Melihat halaman edukasi.

Admin tidak diperlukan untuk MVP.

------------------------------------------------------------------------

# 7. Fitur Utama

## 7.1 Authentication

Implementasikan:

-   Register.
-   Login.
-   Logout.
-   Session authentication.

Gunakan mekanisme authentication bawaan Laravel.

Password login harus disimpan menggunakan hashing Laravel, bukan
encryption.

------------------------------------------------------------------------

# 8. Dashboard

Dashboard menampilkan:

``` text
SecureDoc

Total Encrypted Files
Total Decrypted Files
Recent Activities

[Encrypt Document]
[Decrypt Document]
[View History]
[Learn AES-128]
```

Dashboard tidak boleh menampilkan password atau AES key.

------------------------------------------------------------------------

# 9. Encryption Flow

Flow wajib:

``` text
User
 |
 | Select file
 v
File Validation
 |
 | valid
 v
Input Password
 |
 v
Generate random Salt
 |
 v
Derive AES-128 Key
 |
 v
Generate random 12-byte Nonce
 |
 v
AES-128-GCM Encryption
 |
 v
Generate Authentication Tag
 |
 v
Create encrypted package
 |
 v
Save .enc
 |
 v
Create history record
 |
 v
Download
```

------------------------------------------------------------------------

# 10. Decryption Flow

``` text
User
 |
 | Select .enc
 v
Validate encrypted package
 |
 v
Input Password
 |
 v
Read Salt
 |
 v
Derive AES-128 Key
 |
 v
Read Nonce
 |
 v
Read Authentication Tag
 |
 v
AES-128-GCM Decryption
 |
 +---- authentication failed ---> Error
 |
 v
Restore original file
 |
 v
Create history record
 |
 v
Download
```

------------------------------------------------------------------------

# 11. Cryptographic Specification

## 11.1 Algorithm

Gunakan:

``` text
AES-128-GCM
```

Parameter:

``` text
Key length       = 128 bit
Key length       = 16 bytes
Nonce             = 12 bytes
Authentication tag = 16 bytes
```

AES-128 memiliki 10 rounds secara internal.

Jangan menggunakan AES-192 atau AES-256 untuk MVP.

------------------------------------------------------------------------

# 12. Password → AES Key

Password user bukan langsung digunakan sebagai AES key.

Gunakan PBKDF2.

Flow:

``` text
Password
   +
Random Salt
   |
   v
PBKDF2-HMAC-SHA256
   |
   v
128-bit AES Key
```

Rekomendasi:

``` text
Hash       = SHA-256
Iterations = 210000
Key length = 16 bytes
```

Gunakan random salt minimal 16 bytes.

Contoh konsep PHP:

``` php
$salt = random_bytes(16);

$key = hash_pbkdf2(
    'sha256',
    $password,
    $salt,
    210000,
    32,
    true
);

$key = substr($key, 0, 16);
```

Catatan: implementasi final harus konsisten antara encryption dan
decryption.

------------------------------------------------------------------------

# 13. Nonce / IV

Untuk GCM gunakan nonce 12 bytes.

Generate menggunakan:

``` php
$nonce = random_bytes(12);
```

Nonce harus dibuat baru untuk setiap proses enkripsi.

Jangan menggunakan nonce statis.

Jangan menggunakan:

``` text
123456789012
```

Jangan menggunakan timestamp sebagai satu-satunya sumber nonce.

------------------------------------------------------------------------

# 14. AES Encryption

Secara konseptual:

``` text
Plaintext
    +
AES-128 Key
    +
Nonce
    |
    v
AES-128-GCM
    |
    +---- Ciphertext
    |
    +---- Authentication Tag
```

Gunakan:

``` php
openssl_encrypt(
    $plaintext,
    'aes-128-gcm',
    $key,
    OPENSSL_RAW_DATA,
    $nonce,
    $tag,
    $aad,
    16
);
```

Gunakan raw binary output.

Jangan menggunakan output Base64 sebagai ciphertext internal jika tidak
diperlukan.

------------------------------------------------------------------------

# 15. Additional Authenticated Data

Untuk MVP, AAD boleh berupa string metadata sederhana atau kosong.

Jika menggunakan AAD, nilainya harus sama saat encryption dan
decryption.

Contoh:

``` php
$aad = 'SecureDoc:v1';
```

Gunakan versi format:

``` text
SecureDoc:v1
```

------------------------------------------------------------------------

# 16. Authentication Tag

GCM menghasilkan authentication tag.

Tag harus disimpan bersama encrypted package.

Contoh:

``` text
tag = 16 bytes
```

Authentication tag digunakan untuk memastikan ciphertext tidak
dimodifikasi dan password yang digunakan benar.

Jika tag verification gagal:

``` text
DecryptionException
```

Tampilkan kepada user:

> Password salah atau dokumen telah dimodifikasi/rusak.

Jangan memberikan detail internal cryptographic error kepada user.

------------------------------------------------------------------------

# 17. Format File .enc

Buat encrypted package dalam format JSON yang kemudian disimpan sebagai
binary/text file.

Struktur logical package:

``` json
{
    "version": 1,
    "algorithm": "AES-128-GCM",
    "kdf": "PBKDF2-HMAC-SHA256",
    "iterations": 210000,
    "salt": "<base64>",
    "nonce": "<base64>",
    "tag": "<base64>",
    "original_name": "<filename>",
    "mime_type": "<mime>",
    "ciphertext": "<base64>"
}
```

Catatan:

-   `salt` disimpan karena salt bukan rahasia.
-   `nonce` disimpan karena nonce bukan rahasia.
-   `tag` disimpan karena diperlukan saat dekripsi.
-   `ciphertext` adalah data yang dirahasiakan.
-   Password tidak boleh masuk ke package.
-   AES key tidak boleh masuk ke package.

------------------------------------------------------------------------

# 18. Contoh Package

Contoh:

``` json
{
    "version": 1,
    "algorithm": "AES-128-GCM",
    "kdf": "PBKDF2-HMAC-SHA256",
    "iterations": 210000,
    "salt": "base64...",
    "nonce": "base64...",
    "tag": "base64...",
    "original_name": "tugas-kriptografi.pdf",
    "mime_type": "application/pdf",
    "ciphertext": "base64..."
}
```

File:

``` text
tugas-kriptografi.pdf
```

menjadi:

``` text
tugas-kriptografi.pdf.enc
```

------------------------------------------------------------------------

# 19. Dekripsi

Saat user melakukan dekripsi:

1.  Read `.enc`.
2.  Parse package.
3.  Validate version.
4.  Validate algorithm.
5.  Decode salt.
6.  Decode nonce.
7.  Decode tag.
8.  Decode ciphertext.
9.  Request password.
10. Derive AES key menggunakan parameter yang sama.
11. Call `openssl_decrypt`.
12. Pass authentication tag.
13. Jika gagal, reject.
14. Jika berhasil, restore original file.

Contoh konsep:

``` php
$plaintext = openssl_decrypt(
    $ciphertext,
    'aes-128-gcm',
    $key,
    OPENSSL_RAW_DATA,
    $nonce,
    $tag,
    $aad
);
```

Jika return `false`, proses dianggap gagal.

------------------------------------------------------------------------

# 20. File Validation

Batasi ukuran file MVP:

``` text
Maximum = 50 MB
```

Validasi:

-   File wajib ada.
-   File tidak boleh kosong.
-   Ukuran maksimal 50 MB.
-   Extension harus termasuk daftar yang diizinkan.
-   MIME type harus divalidasi.
-   Nama file harus disanitasi.
-   Jangan percaya filename dari browser.

Allowed extensions:

``` text
pdf
doc
docx
xls
xlsx
ppt
pptx
txt
jpg
jpeg
png
zip
```

------------------------------------------------------------------------

# 21. File Storage

Jangan menyimpan dokumen sensitif pada:

``` text
public/
```

Gunakan:

``` text
storage/app/secure-documents/
```

Struktur:

``` text
secure-documents/
├── encrypted/
│   └── {user_id}/
│
└── decrypted/
    └── {user_id}/
```

File harus private.

Gunakan Laravel Storage abstraction.

------------------------------------------------------------------------

# 22. Filename

Jangan menggunakan nama file user sebagai nama file storage internal.

Gunakan UUID.

Contoh:

``` text
2e2e7c8c-4c9f-4e1f-8a7a-xxxxxxxx.enc
```

Metadata database menyimpan nama asli:

``` text
tugas-kriptografi.pdf
```

------------------------------------------------------------------------

# 23. Database

Gunakan MySQL.

## Table users

Gunakan migration Laravel default.

## Table encryption_histories

Kolom:

``` text
id
user_id
original_filename
stored_filename
file_size
mime_type
algorithm
mode
operation
status
error_message
created_at
updated_at
```

Enum/logical values:

``` text
algorithm:
AES-128

mode:
GCM

operation:
ENCRYPT
DECRYPT

status:
SUCCESS
FAILED
```

Relasi:

``` text
User
  |
  | hasMany
  v
EncryptionHistory
```

------------------------------------------------------------------------

# 24. Security Rules

## Wajib

1.  Jangan menyimpan password encryption.
2.  Jangan menyimpan AES key.
3.  Jangan menampilkan AES key.
4.  Jangan menyimpan decrypted file secara permanen jika tidak
    diperlukan.
5.  Gunakan `random_bytes()`.
6.  Gunakan CSRF protection Laravel.
7.  Gunakan authorization agar user hanya dapat mengakses history
    miliknya.
8.  Jangan menggunakan nama file user langsung sebagai storage path.
9.  Validasi MIME dan extension.
10. Tangani exception secara aman.
11. Jangan memasukkan password ke log.
12. Jangan memasukkan AES key ke log.
13. Jangan memasukkan plaintext dokumen ke log.

------------------------------------------------------------------------

# 25. Decrypted File Handling

Untuk keamanan, hasil dekripsi sebaiknya:

-   dibuat di temporary/private storage,
-   diberikan melalui download response,
-   dihapus setelah download jika memungkinkan.

Jangan membuat folder:

``` text
public/decrypted/
```

yang bisa diakses siapa saja.

------------------------------------------------------------------------

# 26. Routes

Buat route seperti:

``` text
GET  /                       dashboard
GET  /encrypt                encryption form
POST /encrypt                process encryption
GET  /decrypt                decryption form
POST /decrypt                process decryption
GET  /history                history
GET  /history/{id}           history detail
GET  /download/encrypted/{id}
GET  /download/decrypted/{id}
GET  /education/aes-128
```

Semua route sensitif harus membutuhkan authentication.

------------------------------------------------------------------------

# 27. Controllers

## EncryptionController

Method:

``` text
create()
store()
```

### create()

Menampilkan form encryption.

### store()

Melakukan:

1.  Validate request.
2.  Get uploaded file.
3.  Get password.
4.  Call EncryptionService.
5.  Save history.
6.  Return result.

Controller jangan berisi seluruh logic cryptography.

------------------------------------------------------------------------

# 28. DecryptionController

Method:

``` text
create()
store()
```

Controller hanya bertugas menerima request dan memanggil service.

Cryptography logic berada di:

``` text
app/Services/
```

------------------------------------------------------------------------

# 29. EncryptionService

Buat:

``` text
app/Services/EncryptionService.php
```

Responsibility:

-   Read file.
-   Generate salt.
-   Derive key.
-   Generate nonce.
-   Encrypt.
-   Generate tag.
-   Build package.
-   Save encrypted file.
-   Return metadata.

Pseudo-code:

``` php
encrypt(
    UploadedFile $file,
    string $password,
    int $userId
)
```

Return object/array berisi:

``` text
stored_filename
original_filename
size
mime_type
algorithm
mode
```

Jangan return AES key.

------------------------------------------------------------------------

# 30. KeyDerivationService

Buat:

``` text
app/Services/KeyDerivationService.php
```

Method:

``` php
deriveKey(
    string $password,
    string $salt,
    int $iterations
): string
```

KDF harus menjadi service terpisah agar mudah diuji.

------------------------------------------------------------------------

# 31. Education Page

Halaman `/education/aes-128`.

Isi minimal:

## Apa itu kriptografi?

Penjelasan singkat.

## Apa itu enkripsi?

Plaintext → Encryption → Ciphertext.

## Apa itu AES?

Advanced Encryption Standard.

## AES-128

``` text
Key     : 128 bit
Block   : 128 bit
Rounds  : 10
```

## AES Process

Jelaskan:

-   SubBytes
-   ShiftRows
-   MixColumns
-   AddRoundKey

## AES-GCM

Jelaskan:

-   Confidentiality
-   Authentication
-   Authentication Tag
-   Nonce

## Password vs Key

Jelaskan bahwa password user tidak langsung menjadi AES key.

## Salt

Jelaskan fungsi salt.

------------------------------------------------------------------------

# 32. UI Requirements

Gunakan desain sederhana, modern, dan fokus pada pembelajaran.

Warna utama:

-   Putih
-   Biru/indigo
-   Abu-abu

Jangan membuat UI terlalu kompleks.

Navbar:

``` text
SecureDoc
Dashboard
Encrypt
Decrypt
History
Learn AES
Logout
```

------------------------------------------------------------------------

# 33. Encryption UI

Form:

``` text
Encrypt Document

[ Select File ]

Selected:
tugas.pdf
Size:
2.4 MB

Password
[****************]

Confirm Password
[****************]

[ Encrypt Document ]
```

Password confirmation hanya digunakan untuk mencegah typo.

Jangan menyimpan confirmation password.

------------------------------------------------------------------------

# 34. Decryption UI

Form:

``` text
Decrypt Document

[ Select .enc File ]

Selected:
tugas.pdf.enc

Password
[****************]

[ Decrypt Document ]
```

------------------------------------------------------------------------

# 35. Feedback UI

Success:

``` text
✓ Document encrypted successfully.
```

Failure:

``` text
✕ Unable to encrypt document.
```

Wrong password:

``` text
✕ Password salah atau dokumen telah dimodifikasi.
```

Jangan menampilkan:

``` text
openssl error: authentication tag mismatch
```

kepada user.

------------------------------------------------------------------------

# 36. History UI

Table:

``` text
Date
File
Operation
Algorithm
Size
Status
Action
```

Contoh:

``` text
17 Aug 2026
tugas.pdf
ENCRYPT
AES-128-GCM
2.4 MB
SUCCESS
View
```

User hanya boleh melihat history miliknya sendiri.

------------------------------------------------------------------------

# 37. Use Case

## UC-01 Encrypt Document

Actor:

``` text
User
```

Precondition:

``` text
User sudah login.
```

Flow:

1.  User membuka Encrypt.
2.  User memilih file.
3.  User memasukkan password.
4.  User klik Encrypt.
5.  Sistem melakukan validation.
6.  Sistem melakukan key derivation.
7.  Sistem mengenkripsi file.
8.  Sistem menyimpan encrypted package.
9.  Sistem mencatat history.
10. Sistem menyediakan download.

Postcondition:

``` text
Encrypted file tersedia.
```

------------------------------------------------------------------------

## UC-02 Decrypt Document

Flow:

1.  User membuka Decrypt.
2.  User memilih `.enc`.
3.  User memasukkan password.
4.  Sistem membaca metadata.
5.  Sistem melakukan key derivation.
6.  Sistem melakukan AES-128-GCM decryption.
7.  Sistem memverifikasi tag.
8.  Jika valid, file dikembalikan.
9.  Sistem mencatat history.
10. User download file.

------------------------------------------------------------------------

# 38. Testing

Buat feature/unit test.

## Test 01

Input:

``` text
file = test.txt
password = secret123
```

Expected:

``` text
encryption success
```

## Test 02

Encrypt → decrypt dengan password benar.

Expected:

``` text
decrypted content == original content
```

## Test 03

Encrypt → decrypt dengan password salah.

Expected:

``` text
decryption failed
```

## Test 04

Encrypt file kemudian ubah ciphertext.

Expected:

``` text
authentication failed
```

## Test 05

File terlalu besar.

Expected:

``` text
validation failed
```

## Test 06

Unsupported extension.

Expected:

``` text
validation failed
```

## Test 07

User A mencoba mengakses history User B.

Expected:

``` text
403 Forbidden
```

## Test 08

User tidak login membuka halaman encrypt.

Expected:

``` text
redirect to login
```

------------------------------------------------------------------------

# 39. Important Cryptographic Test

Buat test untuk memastikan plaintext tidak sama dengan ciphertext.

``` text
plaintext != ciphertext
```

Kemudian:

``` text
decrypt(encrypt(plaintext)) == plaintext
```

Ini merupakan property penting yang harus dibuktikan dalam testing.

------------------------------------------------------------------------

# 40. Performance Test

Uji minimal:

``` text
100 KB
1 MB
5 MB
10 MB
50 MB
```

Catat:

``` text
File Size
Encryption Time
Decryption Time
Memory Usage
```

Jangan memasukkan angka hasil eksperimen sebelum benar-benar melakukan
pengujian.

------------------------------------------------------------------------

# 41. Acceptance Criteria

Project dianggap selesai jika:

-   [ ] User dapat register/login.
-   [ ] User dapat upload dokumen.
-   [ ] User dapat mengenkripsi dokumen.
-   [ ] Hasil enkripsi menghasilkan `.enc`.
-   [ ] File asli dapat didekripsi kembali.
-   [ ] Password benar dapat melakukan dekripsi.
-   [ ] Password salah menyebabkan dekripsi gagal.
-   [ ] Modifikasi ciphertext dapat terdeteksi.
-   [ ] AES-128 digunakan.
-   [ ] Mode GCM digunakan.
-   [ ] PBKDF2 digunakan untuk menghasilkan key.
-   [ ] Salt dibuat secara random.
-   [ ] Nonce dibuat secara random.
-   [ ] Authentication tag digunakan.
-   [ ] Password tidak disimpan.
-   [ ] AES key tidak disimpan.
-   [ ] File disimpan pada private storage.
-   [ ] History tersedia.
-   [ ] User tidak dapat melihat history user lain.
-   [ ] Education page tersedia.
-   [ ] Test berhasil.
-   [ ] README tersedia.

------------------------------------------------------------------------

# 42. README Project

Buat README yang menjelaskan:

``` text
# SecureDoc

Aplikasi enkripsi dokumen digital menggunakan AES-128-GCM.

## Requirements

PHP >= 8.2
MySQL >= 8
Composer
Node.js

## Installation

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

npm install
npm run build

php artisan storage:link

php artisan serve
```

Jelaskan juga:

-   Cara konfigurasi database.
-   Cara menjalankan aplikasi.
-   Cara menjalankan test.
-   Algoritma yang digunakan.
-   Format encrypted package.
-   Security considerations.

------------------------------------------------------------------------

# 43. Environment

Contoh:

``` env
APP_NAME=SecureDoc
APP_ENV=local
APP_DEBUG=true

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=securedoc
DB_USERNAME=root
DB_PASSWORD=
```

Jangan menyimpan secret tambahan ke repository.

------------------------------------------------------------------------

# 44. Coding Standards

Gunakan:

-   PSR-12.
-   Laravel conventions.
-   Type declaration jika memungkinkan.
-   Dependency injection.
-   Service layer.
-   Form Request validation.
-   Eloquent relationship.
-   Named routes.
-   Meaningful variable names.

Hindari:

-   Logic besar di Controller.
-   Hardcoded password.
-   Hardcoded AES key.
-   Hardcoded nonce.
-   SQL raw tanpa alasan.
-   `dd()` pada production code.
-   Password logging.
-   Ciphertext logging yang tidak diperlukan.

------------------------------------------------------------------------

# 45. Error Handling

Gunakan exception khusus jika diperlukan:

``` text
EncryptionException
DecryptionException
InvalidEncryptedFileException
```

Log error internal secara aman.

User hanya melihat pesan umum.

------------------------------------------------------------------------

# 46. Laravel Form Request

Buat:

``` text
EncryptDocumentRequest
DecryptDocumentRequest
```

Encrypt validation:

``` text
file      required
password  required|min:8
password_confirmation required
```

Decrypt validation:

``` text
file      required
password  required
```

Validasi extension dan ukuran sesuai konfigurasi aplikasi.

------------------------------------------------------------------------

# 47. Configuration

Buat konfigurasi cryptography agar tidak hardcoded di service.

Contoh:

``` php
'algorithm' => 'aes-128-gcm',
'kdf' => 'sha256',
'iterations' => 210000,
'key_length' => 16,
'salt_length' => 16,
'nonce_length' => 12,
'tag_length' => 16,
'version' => 1,
```

Simpan di:

``` text
config/securedoc.php
```

------------------------------------------------------------------------

# 48. Suggested Development Order

AI agent harus mengerjakan project dengan urutan:

## Phase 1 --- Project Setup

1.  Create Laravel project.
2.  Configure `.env`.
3.  Configure MySQL.
4.  Setup authentication.
5.  Setup Bootstrap/Tailwind.
6.  Verify application.

## Phase 2 --- Database

1.  Create encryption_histories migration.
2.  Create model.
3.  Create relationship.
4.  Run migration.

## Phase 3 --- Cryptography

1.  Create KeyDerivationService.
2.  Create EncryptionService.
3.  Implement PBKDF2.
4.  Implement AES-128-GCM.
5.  Implement package format.
6.  Implement decryption.
7.  Write crypto tests.

## Phase 4 --- UI

1.  Dashboard.
2.  Encrypt page.
3.  Decrypt page.
4.  History.
5.  Education page.

## Phase 5 --- Integration

1.  Connect controllers.
2.  Connect services.
3.  Connect storage.
4.  Connect history.
5.  Implement downloads.

## Phase 6 --- Security

1.  Authorization.
2.  Private storage.
3.  File validation.
4.  CSRF.
5.  Error handling.
6.  Sensitive-data logging audit.

## Phase 7 --- Testing

Run:

``` bash
php artisan test
```

All tests should pass.

## Phase 8 --- Documentation

Create:

``` text
README.md
```

Include installation, architecture, cryptographic flow, and testing.

------------------------------------------------------------------------

# 49. AI Agent Rules

AI coding agent wajib mengikuti aturan berikut.

## Rule 1

Jangan mengubah scope utama project tanpa alasan.

## Rule 2

Jangan mengganti AES-128 dengan AES-256.

## Rule 3

Jangan mengganti GCM dengan ECB.

ECB tidak boleh digunakan.

## Rule 4

Jangan menggunakan static IV/nonce.

## Rule 5

Jangan menyimpan password encryption.

## Rule 6

Jangan menyimpan AES key.

## Rule 7

Jangan menaruh encrypted/decrypted private files di `public/`.

## Rule 8

Jangan membuat implementasi AES manual jika OpenSSL tersedia.

## Rule 9

Gunakan Laravel conventions.

## Rule 10

Setelah setiap milestone, jalankan test yang relevan.

## Rule 11

Jika ada ambiguity yang berhubungan dengan security, pilih opsi yang
lebih aman dan dokumentasikan keputusan.

## Rule 12

Jangan menghapus fitur yang sudah berjalan tanpa alasan.

------------------------------------------------------------------------

# 50. Definition of Done

Project selesai apabila:

``` text
Application
    |
    +-- Authentication
    |
    +-- Dashboard
    |
    +-- Encryption
    |      |
    |      +-- PBKDF2
    |      +-- AES-128-GCM
    |      +-- Random Salt
    |      +-- Random Nonce
    |      +-- Authentication Tag
    |
    +-- Decryption
    |
    +-- Download
    |
    +-- History
    |
    +-- Education
    |
    +-- Security
    |
    +-- Testing
    |
    +-- README
```

Semua acceptance criteria harus terpenuhi.

------------------------------------------------------------------------

# 51. Expected Final Result

Setelah project selesai, user dapat melakukan:

``` text
                 SECUREDOC

              ┌─────────────┐
              │  Dashboard  │
              └──────┬──────┘
                     │
             ┌───────┴────────┐
             │                │
             v                v
        ENCRYPT            DECRYPT
             │                │
             v                v
        Select File       Select .enc
             │                │
             v                v
        Password           Password
             │                │
             v                v
       PBKDF2 KDF         PBKDF2 KDF
             │                │
             v                v
        AES-128-GCM       AES-128-GCM
             │                │
             v                v
        file.enc          Original File
```

------------------------------------------------------------------------

# 52. Catatan Akademik

Project ini harus diposisikan sebagai implementasi pembelajaran
kriptografi.

Dalam laporan, jelaskan bahwa:

-   AES-128 adalah algoritma kriptografi simetris.
-   AES memiliki block size 128-bit.
-   AES-128 menggunakan key 128-bit.
-   AES-128 memiliki 10 rounds.
-   GCM digunakan sebagai authenticated encryption mode.
-   Password user tidak digunakan langsung sebagai AES key.
-   PBKDF2 digunakan untuk menghasilkan key.
-   Salt mencegah penggunaan key derivation yang identik untuk password
    yang sama.
-   Nonce harus unik pada setiap encryption.
-   Authentication tag digunakan untuk mendeteksi perubahan ciphertext.
-   Ciphertext tidak dapat dikembalikan menjadi plaintext tanpa key yang
    benar.

------------------------------------------------------------------------

# 53. Instruksi Final untuk AI Coding Agent

Anda adalah AI software engineer yang bertugas mengimplementasikan
project ini.

Kerjakan project secara bertahap dan jangan hanya memberikan contoh
kode.

Prioritas:

1.  Pastikan project dapat dijalankan.
2.  Implementasikan database.
3.  Implementasikan authentication.
4.  Implementasikan AES-128-GCM.
5.  Implementasikan PBKDF2.
6.  Implementasikan encryption.
7.  Implementasikan decryption.
8.  Implementasikan private storage.
9.  Implementasikan history.
10. Implementasikan UI.
11. Implementasikan testing.
12. Jalankan test.
13. Perbaiki error.
14. Buat README.

Sebelum mengubah file, pahami struktur project yang sudah ada.

Jika project Laravel sudah tersedia, jangan membuat project Laravel
baru. Gunakan project yang ada.

Jika dependency belum tersedia, tambahkan dependency hanya jika
benar-benar diperlukan.

Setelah implementasi:

``` bash
php artisan test
```

harus dijalankan.

Pastikan tidak ada:

-   hardcoded AES key,
-   hardcoded nonce,
-   password di log,
-   plaintext di log,
-   private file di public directory,
-   penggunaan AES-ECB,
-   penggunaan AES-128-CBC tanpa alasan yang terdokumentasi.

Final output dari agent harus menjelaskan:

1.  File yang dibuat.
2.  File yang diubah.
3.  Database migration.
4.  Cryptographic implementation.
5.  Cara menjalankan aplikasi.
6.  Cara melakukan test.
7.  Hasil test.
8.  Security considerations.
9.  Known limitations.

## END OF SPECIFICATION
