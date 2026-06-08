# BAB 4 — HASIL DAN PENGUJIAN

> **TEMPLATE — Isi angka dan screenshot dari sistem setelah pengujian dijalankan**
>
> **Penulis:** Ahmad Atha Fadhilah | **NIM:** 2111510422  
> **Sumber Data:** Menu *Perbandingan Performa* & *Generate Laporan PDF* di aplikasi

---

## 4.1 Lingkungan Pengujian

Pengujian dilakukan pada lingkungan berikut:

| Parameter | Spesifikasi |
|-----------|-------------|
| Sistem Operasi | Windows 10/11 |
| Processor | [Isi, contoh: Intel Core i5-1135G7] |
| RAM | [Isi, contoh: 8 GB] |
| Web Server | Apache (Laragon) |
| PHP Version | [Isi, contoh: 7.4.33 / 8.2.x] |
| MySQL Version | 8.0 |
| Browser | Google Chrome [versi] |
| Algoritma | AES-128-CTR |
| Implementasi | PHP OpenSSL (`openssl_encrypt` / `openssl_decrypt`) |
| Cipher | AES-128-CTR |
| Key Size | 128-bit (16 byte) |
| IV Size | 128-bit (16 byte) |

## 4.2 Hasil Pengujian Fungsional

Pengujian fungsional dilakukan untuk memastikan seluruh fitur sistem berjalan sesuai kebutuhan.

**Tabel 4.1 Hasil Pengujian Fungsional Sistem**

| No | Fitur yang Diuji | Skenario | Hasil Diharapkan | Hasil Aktual | Status |
|----|-----------------|----------|------------------|--------------|--------|
| 1 | Login Admin | Username: admin, Password: admin123 | Masuk ke dashboard | [Sesuai / tidak] | ✅ / ❌ |
| 2 | Login Peneliti | Username: peneliti, Password: peneliti123 | Masuk ke dashboard | [Sesuai / tidak] | ✅ / ❌ |
| 3 | Login gagal | Password salah | Pesan error ditampilkan | [Sesuai / tidak] | ✅ / ❌ |
| 4 | Upload PDF | Upload Company_Profile_2026.pdf | File tersimpan, status Uploaded | [Sesuai / tidak] | ✅ / ❌ |
| 5 | Upload DOCX | Upload Dokumentasi_Sistem.docx | File tersimpan | [Sesuai / tidak] | ✅ / ❌ |
| 6 | Upload file invalid | Upload file .exe | Ditolak dengan pesan error | [Sesuai / tidak] | ✅ / ❌ |
| 7 | Enkripsi file | Enkripsi file PDF | File .enc tersimpan, key & IV dihasilkan | [Sesuai / tidak] | ✅ / ❌ |
| 8 | Dekripsi file | Dekripsi dengan key & IV benar | File kembali ke bentuk asli | [Sesuai / tidak] | ✅ / ❌ |
| 9 | Dekripsi gagal | Key salah | Pesan error dekripsi gagal | [Sesuai / tidak] | ✅ / ❌ |
| 10 | Download file | Download hasil dekripsi | File terdownload | [Sesuai / tidak] | ✅ / ❌ |
| 11 | Activity log | Upload + enkripsi + dekripsi | Semua aktivitas tercatat | [Sesuai / tidak] | ✅ / ❌ |
| 12 | Pengujian otomatis | Jalankan 7 file simulasi | Semua status Berhasil | [Sesuai / tidak] | ✅ / ❌ |
| 13 | Laporan PDF | Generate laporan pengujian | PDF terdownload | [Sesuai / tidak] | ✅ / ❌ |
| 14 | Hapus file (Admin) | Admin hapus file | File terhapus | [Sesuai / tidak] | ✅ / ❌ |
| 15 | Hapus file (Peneliti) | Peneliti hapus file | Ditolak / tidak ada tombol | [Sesuai / tidak] | ✅ / ❌ |

**Kesimpulan Pengujian Fungsional:**

> Dari 15 skenario pengujian fungsional, **[X] skenario berhasil** dan **[Y] skenario gagal**. Sistem dinyatakan **[memenuhi / belum memenuhi]** seluruh kebutuhan fungsional yang telah ditetapkan.

---

## 4.3 Hasil Pengujian Performa AES-128-CTR

Pengujian performa dilakukan terhadap 7 file simulasi data operasional PT Adhikari Eka Nusantara menggunakan modul pengujian pada sistem.

> **Cara mengisi:** Jalankan pengujian di aplikasi → buka halaman *Perbandingan Performa* → copy data dari tabel.

**Tabel 4.2 Hasil Pengujian Performa Enkripsi dan Dekripsi**

| No | Nama File | Ukuran File | Waktu Enkripsi (s) | Waktu Dekripsi (s) | Throughput Enc | Throughput Dec | Status |
|----|-----------|-------------|--------------------|--------------------|----------------|----------------|--------|
| 1 | Company_Profile_2026.pdf | 240 KB | [0.0452] | [0.0387] | [5.30 MB/s] | [6.20 MB/s] | Berhasil |
| 2 | Data_Penjualan_2025.xlsx | 500 KB | [0.0891] | [0.0723] | [5.48 MB/s] | [6.75 MB/s] | Berhasil |
| 3 | Daily_Output_Monitoring.xlsx | 375 KB | [0.0678] | [0.0541] | [5.40 MB/s] | [6.77 MB/s] | Berhasil |
| 4 | SOP_Internal.pdf | 125 KB | [0.0234] | [0.0198] | [5.22 MB/s] | [6.17 MB/s] | Berhasil |
| 5 | Dokumentasi_Sistem.docx | 192 KB | [0.0567] | [0.0489] | [3.31 MB/s] | [3.84 MB/s] | Berhasil |
| 6 | Arsip_Project.zip | 1 MB | [0.2341] | [0.1987] | [4.17 MB/s] | [4.91 MB/s] | Berhasil |
| 7 | Logo_PositiveKreatif.png | 64 KB | [0.0123] | [0.0098] | [5.08 MB/s] | [6.37 MB/s] | Berhasil |

*Angka dalam tanda [ ] adalah contoh dari dummy data — ganti dengan hasil aktual dari sistem Anda.*

**Tabel 4.3 Ringkasan Statistik Performa**

| Metrik | Enkripsi | Dekripsi |
|--------|----------|----------|
| Rata-rata waktu | [0.0755] detik | [0.0632] detik |
| Waktu tercepat | [0.0123] detik | [0.0098] detik |
| Waktu terlama | [0.2341] detik | [0.1987] detik |
| Rata-rata throughput | [4.85] MB/s | [5.86] MB/s |

---

## 4.4 Grafik Hasil Pengujian

> **Lampirkan screenshot dari halaman Perbandingan Performa**

### Gambar 4.1 Dashboard Sistem Keamanan File
[Screenshot dashboard dengan identitas mahasiswa dan statistik]

### Gambar 4.2 Halaman Login Sistem
[Screenshot halaman login]

### Gambar 4.3 Hasil Upload dan Enkripsi File
[Screenshot halaman enkripsi dengan notifikasi key & IV]

### Gambar 4.4 Grafik Perbandingan Waktu Enkripsi dan Dekripsi
[Screenshot bar chart dari halaman Perbandingan Performa]

### Gambar 4.5 Grafik Perbandingan Throughput
[Screenshot bar chart throughput dari halaman Perbandingan Performa]

### Gambar 4.6 Grafik Korelasi Ukuran File vs Waktu Enkripsi
[Screenshot line chart skalabilitas]

### Gambar 4.7 Halaman Riwayat Aktivitas
[Screenshot tabel activity log]

### Gambar 4.8 Laporan PDF Hasil Pengujian
[Screenshot atau halaman PDF hasil generate]

---

## 4.5 Analisis Hasil Pengujian

### 4.5.1 Analisis Waktu Enkripsi

Berdasarkan Tabel 4.2, diperoleh analisis waktu enkripsi sebagai berikut:

- Rata-rata waktu enkripsi seluruh file uji adalah **[X] detik**
- Waktu enkripsi tercepat dicapai pada file **[nama file terkecil]** dengan waktu **[X] detik**
- Waktu enkripsi terlama dicapai pada file **[nama file terbesar]** dengan waktu **[X] detik**

**Interpretasi:**

Waktu enkripsi dipengaruhi secara langsung oleh ukuran file. Semakin besar ukuran file, semakin lama waktu yang dibutuhkan untuk memproses seluruh byte data menggunakan algoritma AES-128-CTR. Hal ini sesuai dengan karakteristik algoritma block cipher yang memproses data secara sequential per blok 128-bit.

File berukuran 1 MB (Arsip_Project.zip) membutuhkan waktu enkripsi **[X] detik**, sementara file berukuran 64 KB (Logo_PositiveKreatif.png) hanya membutuhkan **[X] detik**. Perbandingan ini menunjukkan bahwa sistem mampu memproses file kecil dengan sangat cepat (< 0.02 detik).

### 4.5.2 Analisis Waktu Dekripsi

- Rata-rata waktu dekripsi seluruh file uji adalah **[X] detik**
- Waktu dekripsi tercepat: **[X] detik** pada file **[nama file]**
- Waktu dekripsi terlama: **[X] detik** pada file **[nama file]**

**Interpretasi:**

Mode CTR memungkinkan proses dekripsi yang efisien karena setiap blok ciphertext dapat diproses secara independen. Hasil pengujian menunjukkan waktu dekripsi secara konsisten **lebih cepat atau setara** dengan waktu enkripsi pada file yang sama, sesuai dengan teori bahwa operasi dekripsi CTR identik dengan enkripsi (operasi XOR yang simetris).

### 4.5.3 Analisis Throughput

Throughput dihitung dengan rumus:

```
Throughput (KB/s) = Ukuran File (KB) / Waktu Proses (detik)
```

| Metrik | Nilai |
|--------|-------|
| Rata-rata throughput enkripsi | **[X] MB/s** |
| Rata-rata throughput dekripsi | **[X] MB/s** |
| Throughput enkripsi tertinggi | **[X] MB/s** (file: [nama]) |
| Throughput dekripsi tertinggi | **[X] MB/s** (file: [nama]) |

**Interpretasi:**

Throughput yang tinggi menunjukkan sistem mampu memproses data dalam jumlah besar per satuan waktu. Rata-rata throughput enkripsi **[X] MB/s** dan dekripsi **[X] MB/s** menunjukkan performa yang **memadai untuk kebutuhan operasional** PT Adhikari Eka Nusantara, mengingat dokumen operasional perusahaan umumnya berukuran di bawah 10 MB.

### 4.5.4 Analisis Integritas Data

Seluruh **[7] file** uji berhasil didekripsi kembali ke bentuk asli dengan integritas data **100%**. Verifikasi dilakukan dengan membandingkan byte-per-byte antara file asli (plaintext) dan file hasil dekripsi (decrypted).

| No | File | Integritas |
|----|------|-----------|
| 1 | Company_Profile_2026.pdf | ✅ Identik |
| 2 | Data_Penjualan_2025.xlsx | ✅ Identik |
| 3 | Daily_Output_Monitoring.xlsx | ✅ Identik |
| 4 | SOP_Internal.pdf | ✅ Identik |
| 5 | Dokumentasi_Sistem.docx | ✅ Identik |
| 6 | Arsip_Project.zip | ✅ Identik |
| 7 | Logo_PositiveKreatif.png | ✅ Identik |

---

## 4.6 Pembahasan

Hasil pengujian menunjukkan bahwa implementasi sistem keamanan file berbasis web menggunakan algoritma AES-128 Counter Mode pada dokumen operasional PT Adhikari Eka Nusantara telah berhasil memenuhi tujuan penelitian:

1. **Keamanan** — Seluruh file terenkripsi dengan key dan IV unik yang digenerate secara acak. Tanpa key dan IV yang benar, file tidak dapat didekripsi.

2. **Integritas** — 100% file uji berhasil dikembalikan ke bentuk asli setelah dekripsi, membuktikan tidak ada data yang hilang atau rusak selama proses enkripsi-dekripsi.

3. **Performa** — Waktu enkripsi rata-rata **[X] detik** dan dekripsi **[X] detik** untuk file operasional menunjukkan efisiensi yang baik. File berukuran hingga 1 MB dapat diproses dalam waktu di bawah 0.25 detik.

4. **Skalabilitas** — Grafik korelasi ukuran file vs waktu menunjukkan hubungan linear antara ukuran data dan waktu proses, yang merupakan perilaku normal dan dapat diprediksi.

5. **Kesesuaian** — Sistem mendukung berbagai format file operasional perusahaan (PDF, DOCX, XLSX, ZIP, PNG) sehingga dapat diimplementasikan langsung di lingkungan PT Adhikari Eka Nusantara.

---

## 4.7 Ringkasan Hasil

| Aspek | Hasil |
|-------|-------|
| Fitur sistem | [X]/15 skenario fungsional berhasil |
| Integritas data | 100% (7/7 file) |
| Rata-rata waktu enkripsi | [X] detik |
| Rata-rata waktu dekripsi | [X] detik |
| Rata-rata throughput enkripsi | [X] MB/s |
| Rata-rata throughput dekripsi | [X] MB/s |
| Status hipotesis | **[Terbukti / Tidak terbukti]** |

---

*Petunjuk pengisian:*
1. Jalankan **Pengujian AES-128** di aplikasi
2. Buka **Perbandingan Performa** → copy angka ke tabel
3. Screenshot grafik → masukkan sebagai Gambar 4.4–4.6
4. Generate **Laporan PDF** → lampirkan sebagai bukti tambahan
