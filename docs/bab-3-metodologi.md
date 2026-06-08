# BAB 3 — METODOLOGI PENELITIAN

> **Judul Skripsi:**  
> Implementasi Sistem Keamanan File Berbasis Web Menggunakan Algoritma Advanced Encryption Standard (AES)-128 Counter Mode pada Dokumen dan Data Operasional PT Adhikari Eka Nusantara
>
> **Penulis:** Ahmad Atha Fadhilah | **NIM:** 2111510422  
> **Program Studi:** Teknik Informatika | **Fakultas:** Teknologi Informasi  
> **Universitas:** Universitas Budi Luhur

---

## 3.1 Jenis Penelitian

Penelitian ini menggunakan pendekatan **Research and Development (R&D)** dengan metode pengembangan sistem berbasis web. Tujuan penelitian ini adalah menghasilkan produk berupa sistem keamanan file yang dapat diimplementasikan langsung pada lingkungan operasional PT Adhikari Eka Nusantara.

Penelitian ini juga dilakukan dengan pendekatan **eksperimental** pada tahap pengujian, yaitu mengukur performa algoritma AES-128-CTR berdasarkan metrik waktu proses dan throughput.

## 3.2 Lokasi dan Waktu Penelitian

| Item | Keterangan |
|------|------------|
| Lokasi Penelitian | PT Adhikari Eka Nusantara / Laboratorium Komputer |
| Universitas | Universitas Budi Luhur, Jakarta |
| Waktu Penelitian | [Isi bulan/tahun pelaksanaan, contoh: Januari – Juni 2026] |
| Lingkungan Pengembangan | Laragon (Apache + PHP + MySQL) pada Windows |
| Lingkungan Pengujian | Web browser (Chrome/Firefox) pada localhost |

## 3.3 Teknik Pengumpulan Data

Data dikumpulkan melalui dua metode:

### 3.3.1 Studi Literatur

Mengkaji teori dan penelitian terdahulu mengenai:
- Algoritma AES dan mode operasi CTR
- Sistem keamanan file berbasis web
- Metrik performa enkripsi (waktu proses, throughput)

### 3.3.2 Eksperimen / Pengujian Sistem

Melakukan pengujian langsung pada sistem yang dikembangkan dengan:
- Dataset simulasi 7 file operasional PT Adhikari Eka Nusantara
- Pengukuran waktu enkripsi dan dekripsi menggunakan `microtime()`
- Perhitungan throughput berdasarkan ukuran file dan waktu proses
- Verifikasi integritas data (perbandingan plaintext vs hasil dekripsi)

## 3.4 Metode Pengembangan Sistem

Pengembangan sistem menggunakan metode **Prototyping** dengan tahapan sebagai berikut:

```
1. Analisis Kebutuhan
        ↓
2. Perancangan Sistem (UML, ERD, Flowchart)
        ↓
3. Implementasi (Coding PHP Native MVC)
        ↓
4. Pengujian (Fungsional + Performa)
        ↓
5. Evaluasi & Dokumentasi
```

### 3.4.1 Tahap Analisis Kebutuhan

Identifikasi kebutuhan fungsional dan non-fungsional sistem:

**Kebutuhan Fungsional:**

| No | Kebutuhan |
|----|-----------|
| F1 | Sistem mampu melakukan login dan logout pengguna |
| F2 | Sistem mampu mengupload file (PDF, DOCX, XLSX, JPG, PNG, ZIP) |
| F3 | Sistem mampu mengenkripsi file menggunakan AES-128-CTR |
| F4 | Sistem mampu mendekripsi file terenkripsi |
| F5 | Sistem mampu menyimpan file terenkripsi di server |
| F6 | Sistem mampu mencatat dan menampilkan riwayat aktivitas |
| F7 | Sistem mampu melakukan pengujian performa algoritma |
| F8 | Sistem mampu menghasilkan laporan pengujian PDF |

**Kebutuhan Non-Fungsional:**

| No | Kebutuhan |
|----|-----------|
| NF1 | Maksimum ukuran upload: 100 MB |
| NF2 | Password di-hash menggunakan bcrypt |
| NF3 | Proteksi CSRF pada setiap form |
| NF4 | Validasi MIME type file upload |
| NF5 | Antarmuka responsif (Bootstrap 5) |
| NF6 | Response time enkripsi < 1 detik untuk file < 1 MB |

### 3.4.2 Tahap Perancangan Sistem

Perancangan meliputi:

| Dokumen | File Referensi |
|---------|---------------|
| Flowchart Sistem | `docs/flowchart.md` |
| ERD Database | `docs/erd.md` |
| Use Case Diagram | `docs/use-case.md` |
| Activity Diagram | `docs/activity-diagram.md` |
| Arsitektur MVC | `README.md` (struktur folder) |

**Perancangan Database:**

| Tabel | Fungsi |
|-------|--------|
| `users` | Data pengguna (Admin, Peneliti) |
| `files` | Metadata file yang diupload |
| `encryption_logs` | Key, IV, waktu enkripsi/dekripsi |
| `activity_logs` | Log aktivitas pengguna |
| `pengujian_logs` | Hasil pengujian performa |

**Perancangan Arsitektur:**

```
Browser (Client)
      ↓ HTTP Request
Apache Web Server
      ↓
index.php (Router)
      ↓
Controller → Model → MySQL Database
      ↓
View (HTML + Bootstrap + Chart.js)
```

### 3.4.3 Tahap Implementasi

**Teknologi yang digunakan:**

| Layer | Teknologi |
|-------|-----------|
| Backend | PHP Native 8.2+ (OOP, MVC) |
| Database | MySQL 8 |
| Frontend | HTML5, Bootstrap 5, JavaScript, jQuery |
| Tabel Data | DataTables |
| Grafik | Chart.js |
| Notifikasi | SweetAlert2 |
| PDF Report | DomPDF |
| Enkripsi | OpenSSL (AES-128-CTR) |
| Server | Apache (Laragon) |

**Implementasi Algoritma AES-128-CTR:**

```php
// Generate Key 128-bit
$key = random_bytes(16);

// Generate IV 128-bit
$iv = random_bytes(16);

// Enkripsi
$ciphertext = openssl_encrypt(
    $plaintext, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv
);

// Dekripsi
$plaintext = openssl_decrypt(
    $ciphertext, 'AES-128-CTR', $key, OPENSSL_RAW_DATA, $iv
);
```

**Struktur Folder Project:**

```
aes128/
├── index.php          → Entry point & routing
├── config/            → Konfigurasi aplikasi & database
├── controllers/       → Logika bisnis (MVC)
├── models/            → Akses database (MVC)
├── helpers/           → AES, Session, CSRF, Security
├── views/             → Tampilan antarmuka (MVC)
├── assets/            → CSS & JavaScript
├── uploads/           → File yang diupload
├── encrypted/         → File terenkripsi
└── database/          → Skema SQL
```

### 3.4.4 Tahap Pengujian

Pengujian dilakukan dalam dua kategori:

**a. Pengujian Fungsional**

Menguji setiap fitur sistem sesuai kebutuhan fungsional (F1–F8) menggunakan metode **black box testing**.

| ID | Fitur | Skenario Uji | Kriteria Lulus |
|----|-------|-------------|----------------|
| T1 | Login | Input username & password valid | Berhasil masuk dashboard |
| T2 | Upload | Upload file PDF 1 MB | File tersimpan di uploads/ |
| T3 | Enkripsi | Enkripsi file uploaded | File .enc tersimpan, key & IV tercatat |
| T4 | Dekripsi | Dekripsi dengan key & IV benar | File kembali ke bentuk asli |
| T5 | Dekripsi gagal | Dekripsi dengan key salah | Menampilkan pesan error |
| T6 | Activity Log | Lakukan upload & enkripsi | Log tercatat di database |
| T7 | Pengujian | Jalankan pengujian 7 file | Semua status "Berhasil" |
| T8 | Laporan PDF | Generate laporan | File PDF terdownload |

**b. Pengujian Performa**

Mengukur performa algoritma AES-128-CTR dengan metrik:

| Metrik | Rumus | Satuan |
|--------|-------|--------|
| Waktu Enkripsi | `microtime() setelah - microtime() sebelum` | detik |
| Waktu Dekripsi | `microtime() setelah - microtime() sebelum` | detik |
| Throughput | `Ukuran File (KB) / Waktu Proses` | KB/s atau MB/s |

**Dataset Pengujian:**

| No | Nama File | Tipe | Ukuran |
|----|-----------|------|--------|
| 1 | Company_Profile_2026.pdf | PDF | 240 KB |
| 2 | Data_Penjualan_2025.xlsx | XLSX | 500 KB |
| 3 | Daily_Output_Monitoring.xlsx | XLSX | 375 KB |
| 4 | SOP_Internal.pdf | PDF | 125 KB |
| 5 | Dokumentasi_Sistem.docx | DOCX | 192 KB |
| 6 | Arsip_Project.zip | ZIP | 1 MB |
| 7 | Logo_PositiveKreatif.png | PNG | 64 KB |

## 3.5 Alat dan Bahan Penelitian

### 3.5.1 Perangkat Keras

| No | Alat | Spesifikasi |
|----|------|-------------|
| 1 | Laptop/PC | Prosesor Intel/AMD, RAM minimal 8 GB |
| 2 | Storage | Minimal 256 GB |
| 3 | Jaringan | Localhost (tidak memerlukan internet untuk operasional) |

### 3.5.2 Perangkat Lunak

| No | Software | Fungsi |
|----|----------|--------|
| 1 | Laragon / XAMPP | Web server (Apache + PHP + MySQL) |
| 2 | PHP 8.2+ | Bahasa pemrograman backend |
| 3 | MySQL 8 | Database management system |
| 4 | Visual Studio Code / Cursor | Editor kode program |
| 5 | Google Chrome | Browser pengujian |
| 6 | Composer | Dependency manager (DomPDF) |
| 7 | phpMyAdmin | Manajemen database |
| 8 | Microsoft Word | Penulisan skripsi |

## 3.6 Teknik Analisis Data

Data hasil pengujian dianalisis menggunakan:

1. **Analisis Deskriptif** — menghitung rata-rata, minimum, dan maksimum waktu enkripsi/dekripsi serta throughput
2. **Perbandingan** — membandingkan waktu enkripsi vs dekripsi per file
3. **Analisis Korelasi** — menganalisis hubungan ukuran file dengan waktu proses
4. **Verifikasi Integritas** — memastikan hasil dekripsi identik dengan file asli (byte-by-byte comparison)

**Rumus Analisis:**

```
Rata-rata Waktu Enkripsi = Σ Waktu Enkripsi / Jumlah File

Rata-rata Throughput = Σ (Ukuran File / Waktu Proses) / Jumlah File

Integritas Data = (Plaintext == Decrypted) ? "Berhasil" : "Gagal"
```

Hasil analisis disajikan dalam bentuk:
- Tabel perbandingan performa
- Grafik batang (Chart.js) waktu enkripsi vs dekripsi
- Grafik throughput
- Laporan PDF otomatis

---

*Catatan: Sesuaikan bagian 3.2 (waktu penelitian) dan 3.5.1 (spesifikasi hardware yang Anda gunakan) dengan kondisi aktual saat penyusunan skripsi.*
