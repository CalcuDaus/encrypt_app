<?php ob_start(); ?>
<div class="max-w-4xl mx-auto">
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Mengenal Kriptografi & AES-128</h1>
        <p class="text-lg text-slate-500">Panduan pembelajaran mengenai teknologi di balik SecureDoc.</p>
    </div>

    <div class="space-y-12">
        <section class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-2xl font-bold text-indigo-700 mb-4 flex items-center gap-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Apa itu Kriptografi & Enkripsi?
            </h2>
            <p class="text-slate-700 leading-relaxed mb-4">
                <strong>Kriptografi</strong> adalah ilmu dan seni untuk menjaga kerahasiaan pesan. Dalam dunia digital, teknik utama yang digunakan adalah <strong>enkripsi</strong>.
            </p>
            <div class="bg-slate-50 p-4 rounded-lg font-mono text-sm text-center">
                Plaintext (Data Asli) &rarr; Proses Enkripsi &rarr; Ciphertext (Data Rahasia)
            </div>
        </section>

        <section class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-2xl font-bold text-indigo-700 mb-4">Advanced Encryption Standard (AES)</h2>
            <p class="text-slate-700 leading-relaxed mb-4">
                AES adalah standar enkripsi simetris yang diadopsi oleh pemerintah Amerika Serikat dan kini digunakan di seluruh dunia. "Simetris" berarti kunci yang sama digunakan untuk mengenkripsi dan mendekripsi data.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <div class="bg-indigo-50 p-4 rounded border border-indigo-100 text-center">
                    <div class="font-bold text-indigo-900 mb-1">Key Size</div>
                    <div class="text-indigo-700">128-bit (16 bytes)</div>
                </div>
                <div class="bg-indigo-50 p-4 rounded border border-indigo-100 text-center">
                    <div class="font-bold text-indigo-900 mb-1">Block Size</div>
                    <div class="text-indigo-700">128-bit</div>
                </div>
                <div class="bg-indigo-50 p-4 rounded border border-indigo-100 text-center">
                    <div class="font-bold text-indigo-900 mb-1">Rounds</div>
                    <div class="text-indigo-700">10 Putaran</div>
                </div>
            </div>
            
            <h3 class="text-lg font-bold text-slate-800 mt-6 mb-2">Proses Internal AES</h3>
            <ul class="list-disc list-inside space-y-2 text-slate-700">
                <li><strong>SubBytes:</strong> Substitusi byte menggunakan tabel S-Box.</li>
                <li><strong>ShiftRows:</strong> Pergeseran baris matriks state.</li>
                <li><strong>MixColumns:</strong> Pencampuran data dalam kolom matriks.</li>
                <li><strong>AddRoundKey:</strong> XOR state dengan sub-key dari jadwal kunci.</li>
            </ul>
        </section>

        <section class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-2xl font-bold text-indigo-700 mb-4">Mode GCM (Galois/Counter Mode)</h2>
            <p class="text-slate-700 leading-relaxed">
                SecureDoc menggunakan <strong>AES-128-GCM</strong>. GCM adalah mode operasi yang tidak hanya memberikan kerahasiaan (<em>confidentiality</em>), tetapi juga otentikasi data (<em>integrity</em>).
            </p>
            <ul class="mt-4 space-y-3 text-slate-700">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span><strong>Nonce (Number Used Once):</strong> Nilai 12-byte acak yang memastikan ciphertext selalu berbeda meskipun plaintext dan password-nya sama.</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span><strong>Authentication Tag:</strong> Signature 16-byte yang menempel pada ciphertext. Jika 1 byte saja ciphertext diubah oleh hacker, tag verifikasi akan gagal dan proses dekripsi ditolak secara otomatis.</span>
                </li>
            </ul>
        </section>

        <section class="bg-white p-8 rounded-xl shadow-sm border border-slate-200">
            <h2 class="text-2xl font-bold text-indigo-700 mb-4">Password vs AES Key</h2>
            <p class="text-slate-700 leading-relaxed">
                Password yang diketik oleh user (misal: "rahasia123") <strong>TIDAK BISA</strong> langsung digunakan sebagai kunci AES karena kunci AES wajib berukuran tepat 128-bit secara matematis.
            </p>
            <div class="mt-4 p-4 border border-yellow-200 bg-yellow-50 rounded text-yellow-800">
                Oleh karena itu, digunakan <strong>KDF (Key Derivation Function)</strong> berjenis <strong>PBKDF2-HMAC-SHA256</strong>.
            </div>
            <p class="text-slate-700 leading-relaxed mt-4">
                PBKDF2 mencampurkan password user dengan <strong>Salt</strong> (data acak) dan melakukan <em>hashing</em> berulang-ulang sebanyak <strong>210,000 iterasi</strong>. Ini membuat proses pencarian password secara <em>brute-force</em> menjadi sangat lambat bagi penyerang.
            </p>
        </section>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Belajar AES-128 - SecureDoc';
require __DIR__ . '/layouts/main.php';
