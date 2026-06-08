# Panduan Penggunaan Sistem Keamanan File AES-128-CTR

**PT Adhikari Eka Nusantara** | PositifKreatif.id

**Peneliti:** Ahmad Atha Fadhilah (2111510422)  
**Program Studi:** Teknik Informatika — Universitas Budi Luhur

---

## Daftar Isi

1. [Persyaratan Sistem](#1-persyaratan-sistem)
2. [Akses Aplikasi](#2-akses-aplikasi)
3. [Login dan Logout](#3-login-dan-logout)
4. [Dashboard](#4-dashboard)
5. [Manajemen File](#5-manajemen-file)
6. [Enkripsi File](#6-enkripsi-file)
7. [Dekripsi File](#7-dekripsi-file)
8. [Riwayat Aktivitas](#8-riwayat-aktivitas)
9. [Pengujian AES-128 CTR](#9-pengujian-aes-128-ctr)
10. [Perbandingan Performa](#10-perbandingan-performa)
11. [Generate Laporan PDF](#11-generate-laporan-pdf)
12. [Troubleshooting](#12-troubleshooting)

---

## 1. Persyaratan Sistem

| Komponen | Spesifikasi |
|----------|-------------|
| Browser | Chrome, Firefox, Edge (versi terbaru) |
| Server | Apache (Laragon / XAMPP) |
| PHP | 7.4 atau lebih tinggi |
| MySQL | 8.0 |
| Ekstensi PHP | openssl, pdo_mysql, fileinfo, mbstring |

---

## 2. Akses Aplikasi

1. Pastikan **Apache** dan **MySQL** sudah berjalan di Laragon/XAMPP
2. Buka browser, akses:

```
http://localhost/aes128/
```

3. Jika belum pernah install database, buka terlebih dahulu:

```
http://localhost/aes128/install.php
```

4. Hapus file `install.php` setelah instalasi berhasil

---

## 3. Login dan Logout

### 3.1 Login

1. Buka halaman login
2. Masukkan **Username** dan **Password**
3. Klik tombol **Login**

**Akun default:**

| Role | Username | Password | Hak Akses |
|------|----------|----------|-----------|
| Admin | `admin` | `admin123` | Semua fitur + hapus file |
| Peneliti | `peneliti` | `peneliti123` | Upload, enkripsi, dekripsi, pengujian |

### 3.2 Logout

Klik tombol **Logout** di pojok kanan atas navbar.

---

## 4. Dashboard

Dashboard menampilkan ringkasan sistem:

| Komponen | Keterangan |
|----------|------------|
| Identitas Mahasiswa | Data peneliti skripsi |
| Total File | Jumlah seluruh file yang diupload |
| File Terenkripsi | File yang sudah melalui proses enkripsi |
| File Terdekripsi | File yang sudah didekripsi |
| Total Aktivitas | Jumlah log aktivitas pengguna |
| Grafik Enkripsi Bulanan | Chart batang aktivitas enkripsi per bulan |
| Grafik Dekripsi Bulanan | Chart garis aktivitas dekripsi per bulan |
| Aktivitas Terbaru | 10 aktivitas terakhir |

---

## 5. Manajemen File

**Menu:** Sidebar → **Manajemen File**

### 5.1 Upload File

1. Klik area **Drag & Drop** atau klik untuk memilih file
2. Format yang diizinkan: **PDF, DOCX, XLSX, JPG, PNG, ZIP**
3. Ukuran maksimum: **100 MB**
4. Klik **Upload File**
5. File tersimpan di folder `uploads/`

### 5.2 Melihat Daftar File

Tabel menampilkan:
- Nama file asli
- Ukuran
- Tipe MIME
- Status (Uploaded / Terenkripsi / Terdekripsi)
- Tanggal upload

### 5.3 Hapus File (Admin saja)

1. Klik ikon **tempat sampah** pada baris file
2. Konfirmasi di popup SweetAlert
3. File dihapus dari server dan database

---

## 6. Enkripsi File

**Menu:** Sidebar → **Enkripsi File**

### Langkah-langkah:

1. Pilih file dari dropdown (hanya file berstatus **Uploaded**)
2. Klik **Enkripsi File**
3. Konfirmasi di popup SweetAlert
4. Sistem otomatis:
   - Generate **AES Key** 128-bit
   - Generate **IV** (Initialization Vector) 128-bit
   - Enkripsi menggunakan **AES-128-CTR** (`openssl_encrypt`)
   - Simpan hasil ke folder `encrypted/`
   - Simpan metadata (key, IV, waktu) ke database
5. Notifikasi sukses menampilkan:
   - Ukuran file asli
   - Ukuran file terenkripsi
   - Waktu proses (detik)
   - Key dan IV (Base64) — **simpan jika diperlukan manual**

### Catatan Penting:
- Key dan IV disimpan di database (`encryption_logs`)
- Status file berubah menjadi **Terenkripsi**
- Aktivitas tercatat di log sistem

---

## 7. Dekripsi File

**Menu:** Sidebar → **Dekripsi File**

### Langkah-langkah:

1. Pilih file terenkripsi dari dropdown
2. Field **AES Key** dan **IV** terisi otomatis dari database
   - Bisa juga diisi manual jika key disimpan terpisah
3. Klik **Dekripsi & Download**
4. Konfirmasi di popup SweetAlert
5. Sistem melakukan dekripsi (`openssl_decrypt`)
6. Klik link download di notifikasi sukses
7. File asli tersimpan sementara dan siap diunduh

### Tabel File Terenkripsi menampilkan:
- Ukuran asli vs ukuran terenkripsi
- Waktu enkripsi
- Waktu dekripsi (jika sudah pernah didekripsi)

---

## 8. Riwayat Aktivitas

**Menu:** Sidebar → **Riwayat Aktivitas**

Menampilkan log seluruh aktivitas pengguna:

| Aktivitas | Keterangan |
|-----------|------------|
| Upload File | File yang diupload ke sistem |
| Enkripsi File | File yang dienkripsi beserta waktu proses |
| Dekripsi File | File yang didekripsi beserta waktu proses |
| Download File | File yang diunduh setelah dekripsi |

Data log mencakup: waktu, nama user, keterangan, dan IP address.

Fitur **DataTables** tersedia untuk pencarian dan sorting.

---

## 9. Pengujian AES-128 CTR

**Menu:** Sidebar → **Pengujian AES-128**

Modul khusus untuk kebutuhan skripsi/sidang.

### Dataset Simulasi (7 file):

| No | Nama File | Ukuran |
|----|-----------|--------|
| 1 | Company_Profile_2026.pdf | 240 KB |
| 2 | Data_Penjualan_2025.xlsx | 500 KB |
| 3 | Daily_Output_Monitoring.xlsx | 375 KB |
| 4 | SOP_Internal.pdf | 125 KB |
| 5 | Dokumentasi_Sistem.docx | 192 KB |
| 6 | Arsip_Project.zip | 1 MB |
| 7 | Logo_PositiveKreatif.png | 64 KB |

### Langkah Pengujian:

1. Klik **Jalankan Pengujian**
2. Konfirmasi di popup
3. Sistem otomatis:
   - Enkripsi setiap file
   - Dekripsi setiap file
   - Verifikasi integritas data (plaintext vs decrypted)
   - Catat waktu enkripsi dan dekripsi
4. Hasil ditampilkan di tabel dengan kolom Status (Berhasil/Gagal)

---

## 10. Perbandingan Performa

**Menu:** Sidebar → **Perbandingan Performa**

Halaman ini menyajikan data untuk **Bab 4 Skripsi**.

### Data yang ditampilkan:

| Metrik | Keterangan |
|--------|------------|
| Ukuran File | Dalam B/KB/MB |
| Waktu Enkripsi | Dalam detik |
| Waktu Dekripsi | Dalam detik |
| Throughput Enkripsi | KB/s atau MB/s |
| Throughput Dekripsi | KB/s atau MB/s |

**Rumus Throughput:**
```
Throughput = Ukuran File (KB) / Waktu Proses (detik)
```

### Grafik:
1. **Perbandingan Waktu Proses** — bar chart enkripsi vs dekripsi
2. **Perbandingan Throughput** — bar chart throughput enc vs dec
3. **Korelasi Ukuran vs Waktu** — line chart skalabilitas

### Analisis Otomatis:
- Rata-rata, min, max waktu enkripsi/dekripsi
- File tercepat dan terlama
- Kesimpulan siap pakai untuk skripsi

> **Tips Sidang:** Screenshot halaman ini untuk lampiran Bab 4.

---

## 11. Generate Laporan PDF

**Menu:** Pengujian AES-128 → **Generate Laporan PDF**

1. Pastikan pengujian sudah dijalankan
2. Klik **Generate Laporan PDF**
3. File PDF otomatis terdownload

**Isi Laporan:**
1. Data Pengujian (algoritma, key size, IV size)
2. Tabel Hasil Pengujian (termasuk throughput)
3. Analisis Waktu Enkripsi
4. Analisis Waktu Dekripsi
5. Analisis Throughput
6. Kesimpulan

---

## 12. Troubleshooting

| Masalah | Solusi |
|---------|--------|
| Halaman 404 | Pastikan mod_rewrite aktif, cek `.htaccess` |
| Login gagal | Jalankan `install.php` untuk reset password |
| Upload gagal | Cek ukuran file (max 100MB), cek permission folder `uploads/` |
| Enkripsi gagal | Pastikan ekstensi `openssl` aktif di PHP |
| Dekripsi gagal | Pastikan Key dan IV benar (copy dari notifikasi enkripsi) |
| PDF error | Jalankan `composer install` di folder project |
| Grafik kosong | Jalankan pengujian terlebih dahulu |
| CSS tidak muncul | Cek `base_url` di `config/app.php` |

---

## Alur Penggunaan Lengkap

```
Login
  ↓
Dashboard (lihat statistik)
  ↓
Upload File (PDF/DOCX/XLSX/JPG/PNG/ZIP)
  ↓
Enkripsi File (AES-128-CTR, auto key & IV)
  ↓
[Dokumen aman tersimpan di encrypted/]
  ↓
Dekripsi File (input key & IV → download)
  ↓
Pengujian AES-128 (untuk skripsi)
  ↓
Perbandingan Performa (Bab 4)
  ↓
Generate Laporan PDF
  ↓
Logout
```

---

*Dokumen ini merupakan panduan resmi penggunaan Sistem Keamanan File AES-128-CTR untuk keperluan skripsi dan operasional PT Adhikari Eka Nusantara.*
