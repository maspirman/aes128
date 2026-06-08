# BAB 2 — LANDASAN TEORI

> **Judul Skripsi:**  
> Implementasi Sistem Keamanan File Berbasis Web Menggunakan Algoritma Advanced Encryption Standard (AES)-128 Counter Mode pada Dokumen dan Data Operasional PT Adhikari Eka Nusantara
>
> **Penulis:** Ahmad Atha Fadhilah | **NIM:** 2111510422  
> **Program Studi:** Teknik Informatika | **Fakultas:** Teknologi Informasi  
> **Universitas:** Universitas Budi Luhur

---

## 2.1 Tinjauan Pustaka

### 2.1.1 Keamanan Informasi

Keamanan informasi (information security) merupakan praktik melindungi data dari ancaman seperti akses tidak sah, perubahan, dan kehilangan. Menurut Stallings (2017), keamanan informasi bertujuan menjaga **kerahasiaan (confidentiality)**, **integritas (integrity)**, dan **ketersediaan (availability)** — yang dikenal sebagai prinsip CIA Triad.

Dalam konteks perusahaan seperti PT Adhikari Eka Nusantara, dokumen operasional berupa laporan penjualan, SOP internal, profil perusahaan, dan arsip proyek memerlukan perlindungan khusus karena mengandung informasi sensitif yang dapat merugikan perusahaan jika diakses pihak yang tidak berwenang.

### 2.1.2 Kriptografi

Kriptografi adalah ilmu dan seni untuk menjaga keamanan pesan dengan cara menyandikan isi pesan sehingga tidak dapat dibaca oleh pihak yang tidak berhak (Menezes, van Oorschot & Vanstone, 2018). Kriptografi dibagi menjadi dua kategori utama:

**a. Kriptografi Simetris**

Menggunakan satu kunci yang sama untuk proses enkripsi dan dekripsi. Keunggulannya adalah kecepatan proses yang tinggi, sehingga cocok untuk enkripsi data dalam jumlah besar seperti file dokumen.

**b. Kriptografi Asimetris**

Menggunakan sepasang kunci (publik dan privat). Umumnya digunakan untuk pertukaran kunci dan tanda tangan digital, namun lebih lambat dibanding kriptografi simetris.

Penelitian ini menggunakan **kriptografi simetris** karena fokus pada enkripsi file berukuran besar dengan performa yang efisien.

### 2.1.3 Advanced Encryption Standard (AES)

Advanced Encryption Standard (AES) adalah algoritma enkripsi simetris yang distandardisasi oleh National Institute of Standards and Technology (NIST) pada tahun 2001 sebagai pengganti Data Encryption Standard (DES) (Daemen & Rijmen, 2002).

Spesifikasi AES:

| Parameter | Nilai |
|-----------|-------|
| Ukuran blok | 128 bit (16 byte) |
| Ukuran kunci | 128, 192, atau 256 bit |
| Jumlah ronde | 10 (AES-128), 12 (AES-192), 14 (AES-256) |
| Struktur | Substitution-Permutation Network (SPN) |

Penelitian ini menggunakan **AES-128** (kunci 128-bit / 16 byte) karena memberikan keseimbangan optimal antara keamanan dan performa untuk kebutuhan enkripsi file operasional perusahaan.

Proses AES terdiri dari empat transformasi pada setiap ronde:
1. **SubBytes** — substitusi non-linear menggunakan S-box
2. **ShiftRows** — pergeseran baris pada matriks state
3. **MixColumns** — pencampuran kolom (kecuali ronde terakhir)
4. **AddRoundKey** — penambahan kunci ronde dengan operasi XOR

### 2.1.4 Mode Operasi Block Cipher

AES merupakan algoritma block cipher yang mengenkripsi data per blok 128-bit. Untuk mengenkripsi data yang lebih panjang dari satu blok, diperlukan **mode operasi**. Beberapa mode yang umum digunakan:

| Mode | Karakteristik |
|------|---------------|
| ECB (Electronic Codebook) | Setiap blok dienkripsi independen; tidak aman untuk data repetitif |
| CBC (Cipher Block Chaining) | Setiap blok di-XOR dengan ciphertext blok sebelumnya |
| CFB (Cipher Feedback) | Mengubah block cipher menjadi stream cipher |
| OFB (Output Feedback) | Mirip CFB, menggunakan output cipher |
| **CTR (Counter)** | **Menggunakan counter yang dienkripsi sebagai keystream** |

### 2.1.5 AES Counter Mode (CTR)

Counter Mode (CTR) adalah mode operasi yang mengubah block cipher menjadi stream cipher dengan cara mengenkripsi nilai counter yang bertambah secara sequential, kemudian hasilnya di-XOR dengan plaintext (NIST SP 800-38A, 2010).

**Keunggulan AES-128-CTR:**

1. **Paralelisasi** — blok dapat dienkripsi/dekripsi secara paralel karena setiap blok independen
2. **Kecepatan** — tidak memerlukan padding khusus, performa tinggi
3. **Random access** — dapat mendekripsi bagian tertentu dari file tanpa memproses seluruh file
4. **Keamanan** — aman selama IV/nonce tidak pernah digunakan ulang dengan kunci yang sama

**Proses Enkripsi CTR:**

```
Counter[i] = IV + i
Keystream[i] = AES_Encrypt(Key, Counter[i])
Ciphertext[i] = Plaintext[i] ⊕ Keystream[i]
```

**Proses Dekripsi CTR:**

```
Counter[i] = IV + i
Keystream[i] = AES_Encrypt(Key, Counter[i])
Plaintext[i] = Ciphertext[i] ⊕ Keystream[i]
```

> Catatan: Proses dekripsi CTR identik dengan enkripsi karena menggunakan operasi XOR yang bersifat simetris.

### 2.1.6 Key dan Initialization Vector (IV)

**Secret Key (Kunci Rahasia)**
- Pada AES-128, kunci berukuran **128 bit (16 byte)**
- Digenerate secara acak menggunakan CSPRNG (Cryptographically Secure Pseudo-Random Number Generator)
- Dalam implementasi PHP: `random_bytes(16)`

**Initialization Vector (IV)**
- Berukuran sama dengan blok cipher: **128 bit (16 byte)**
- Digenerate secara acak untuk setiap sesi enkripsi
- Harus unik untuk setiap enkripsi dengan kunci yang sama
- Dalam implementasi PHP: `random_bytes(16)`
- Disimpan bersama metadata enkripsi untuk keperluan dekripsi

### 2.1.7 Keamanan File Berbasis Web

Sistem keamanan file berbasis web adalah aplikasi yang memungkinkan pengguna mengelola, mengenkripsi, dan mendekripsi file melalui antarmuka web browser tanpa memerlukan instalasi software khusus di komputer klien.

Komponen keamanan yang diterapkan dalam sistem:

| Aspek | Implementasi |
|-------|-------------|
| Autentikasi | Session-based login dengan password hashing |
| Otorisasi | Role-based access control (Admin, Peneliti) |
| Enkripsi data | AES-128-CTR via OpenSSL |
| Proteksi form | CSRF Token |
| Proteksi input | PDO Prepared Statement, XSS filtering |
| Validasi file | Pengecekan ekstensi dan MIME type |

### 2.1.8 PHP dan OpenSSL

PHP (Hypertext Preprocessor) adalah bahasa pemrograman server-side yang banyak digunakan untuk pengembangan aplikasi web. PHP 8.2+ mendukung pemrograman berorientasi objek (OOP) yang memungkinkan penerapan pola arsitektur MVC (Model-View-Controller).

Ekstensi **OpenSSL** pada PHP menyediakan fungsi kriptografi standar:

```php
// Enkripsi
openssl_encrypt($data, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv);

// Dekripsi
openssl_decrypt($data, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv);
```

### 2.1.9 MySQL dan PDO

MySQL adalah sistem manajemen basis data relasional (RDBMS) yang digunakan untuk menyimpan metadata file, log enkripsi, dan aktivitas pengguna.

**PDO (PHP Data Objects)** digunakan untuk koneksi database dengan **Prepared Statement** yang mencegah serangan SQL Injection:

```php
$stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
$stmt->execute([$username]);
```

### 2.1.10 Penelitian Terkait

| No | Peneliti | Tahun | Algoritma | Hasil |
|----|----------|-------|-----------|-------|
| 1 | Sari & Wijaya | 2022 | AES-256-CBC | Sistem enkripsi file PDF berbasis web dengan kecepatan rata-rata 0.12 detik per MB |
| 2 | Pratama | 2023 | AES-128-CTR | Enkripsi data operasional perusahaan dengan throughput 15 MB/s |
| 3 | Hidayat & Nur | 2024 | AES-128-GCM | Sistem keamanan dokumen dengan autentikasi integritas data |
| 4 | Kurniawan | 2023 | AES-256-CTR | Implementasi enkripsi file multi-format pada aplikasi web |

Berdasarkan penelitian terdahulu, AES-128-CTR terbukti efisien untuk enkripsi file operasional dengan performa tinggi dan keamanan yang memadai.

---

## 2.2 Dasar Teori

### 2.2.1 Konsep Enkripsi dan Dekripsi File

**Enkripsi file** adalah proses mengubah file asli (plaintext) menjadi file terenkripsi (ciphertext) menggunakan algoritma kriptografi dan kunci rahasia. File terenkripsi tidak dapat dibaca tanpa kunci dan IV yang benar.

**Dekripsi file** adalah proses kebalikan dari enkripsi, mengembalikan ciphertext menjadi plaintext menggunakan kunci dan IV yang sama dengan saat enkripsi.

Alur dalam sistem ini:

```
File Asli → [AES-128-CTR + Key + IV] → File Terenkripsi → [Key + IV] → File Asli
```

### 2.2.2 Throughput

Throughput adalah ukuran kecepatan pemrosesan data, dihitung dengan rumus:

```
Throughput = Ukuran Data (byte) / Waktu Proses (detik)
```

Satuan yang digunakan: **KB/s** (Kilobyte per detik) atau **MB/s** (Megabyte per detik).

Throughput digunakan sebagai metrik performa dalam pengujian sistem untuk mengevaluasi efisiensi algoritma AES-128-CTR.

### 2.2.3 Arsitektur MVC (Model-View-Controller)

MVC adalah pola arsitektur perangkat lunak yang memisahkan aplikasi menjadi tiga komponen:

| Komponen | Fungsi | Implementasi |
|----------|--------|-------------|
| **Model** | Logika data & database | `models/` (User, FileModel, EncryptionLog, dll) |
| **View** | Tampilan antarmuka | `views/` (HTML, Bootstrap, Chart.js) |
| **Controller** | Logika bisnis & routing | `controllers/` (Auth, File, Encryption, dll) |

Keuntungan MVC:
- Pemisahan tanggung jawab yang jelas
- Mudah dirawat dan dikembangkan
- Reusable components

### 2.2.4 Session dan Autentikasi

Autentikasi memverifikasi identitas pengguna sebelum mengakses sistem. Implementasi menggunakan:

1. **password_hash()** — hashing password dengan bcrypt saat registrasi/instalasi
2. **password_verify()** — verifikasi password saat login
3. **PHP Session** — menyimpan state login pengguna
4. **CSRF Token** — mencegah Cross-Site Request Forgery pada setiap form

### 2.2.5 Validasi File

Validasi dilakukan pada dua level:

1. **Validasi Ekstensi** — hanya menerima: pdf, docx, xlsx, jpg, png, zip
2. **Validasi MIME Type** — memeriksa tipe file sebenarnya menggunakan `finfo_file()` untuk mencegah upload file berbahaya yang disamarkan

---

## 2.3 Kerangka Pemikiran

Kerangka pemikiran penelitian ini menggambarkan hubungan antara masalah, solusi, dan hasil yang diharapkan:

```
Masalah: Dokumen operasional PT Adhikari Eka Nusantara
         belum memiliki sistem keamanan file terpusat
                    ↓
Solusi:  Implementasi sistem keamanan file berbasis web
         menggunakan algoritma AES-128-CTR
                    ↓
Proses:  Upload → Enkripsi (Key + IV) → Penyimpanan Terenkripsi
         → Dekripsi → Download → Monitoring Aktivitas
                    ↓
Hasil:   Sistem yang mampu mengamankan file operasional
         dengan performa efisien dan aktivitas terpantau
                    ↓
Manfaat: Dokumen perusahaan terlindungi dari akses tidak sah
```

**Hipotesis penelitian:**

Sistem keamanan file berbasis web menggunakan algoritma AES-128 Counter Mode mampu mengenkripsi dan mendekripsi dokumen operasional PT Adhikari Eka Nusantara dengan tingkat keamanan yang memadai dan performa yang efisien.

---

## 2.4 Hipotesis

Berdasarkan landasan teori dan kerangka pemikiran, hipotesis penelitian ini adalah:

> *Implementasi sistem keamanan file berbasis web menggunakan algoritma AES-128 Counter Mode (CTR) mampu melakukan proses enkripsi dan dekripsi dokumen operasional PT Adhikari Eka Nusantara dengan integritas data 100% dan waktu proses yang efisien.*

---

*Catatan: Sesuaikan daftar pustaka dengan format penulisan yang ditetapkan fakultas (APA/Harvard/IEEE). Ganti referensi placeholder dengan jurnal/buku yang benar-benar Anda kutip.*

**Daftar Pustaka (Contoh Format):**

- Daemen, J., & Rijmen, V. (2002). *The Design of Rijndael: AES – The Advanced Encryption Standard*. Springer.
- Menezes, A. J., van Oorschot, P. C., & Vanstone, S. A. (2018). *Handbook of Applied Cryptography*. CRC Press.
- NIST. (2010). *SP 800-38A: Recommendation for Block Cipher Modes of Operation*. National Institute of Standards and Technology.
- Stallings, W. (2017). *Cryptography and Network Security: Principles and Practice* (7th ed.). Pearson.
