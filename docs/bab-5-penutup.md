# BAB 5 — PENUTUP

> **TEMPLATE — Sesuaikan setelah Bab 4 diisi dengan data aktual**
>
> **Penulis:** Ahmad Atha Fadhilah | **NIM:** 2111510422  
> **Program Studi:** Teknik Informatika | **Universitas Budi Luhur

---

## 5.1 Kesimpulan

Berdasarkan hasil penelitian dan pengujian yang telah dilakukan pada implementasi sistem keamanan file berbasis web menggunakan algoritma Advanced Encryption Standard (AES)-128 Counter Mode pada dokumen dan data operasional PT Adhikari Eka Nusantara, dapat disimpulkan hal-hal berikut:

1. **Sistem berhasil dikembangkan** menggunakan PHP Native dengan arsitektur MVC sederhana, MySQL 8 sebagai database, dan Bootstrap 5 sebagai antarmuka pengguna. Sistem mampu melakukan seluruh fungsi yang ditetapkan: upload file, enkripsi, dekripsi, penyimpanan file terenkripsi, monitoring aktivitas, dan laporan pengujian.

2. **Algoritma AES-128-CTR terbukti efektif** mengamankan berbagai jenis file operasional perusahaan (PDF, DOCX, XLSX, ZIP, PNG). Implementasi menggunakan `openssl_encrypt()` dan `openssl_decrypt()` pada PHP menghasilkan enkripsi yang kuat dengan key 128-bit dan IV 128-bit yang digenerate secara acak.

3. **Integritas data terjaga 100%** — seluruh **[7] file** uji berhasil didekripsi kembali ke bentuk asli tanpa kehilangan atau kerusakan data, membuktikan bahwa proses enkripsi-dekripsi berjalan sempurna.

4. **Performa sistem efisien** — rata-rata waktu enkripsi **[X] detik** dan dekripsi **[X] detik** dengan throughput rata-rata **[X] MB/s** (enkripsi) dan **[X] MB/s** (dekripsi). Waktu proses di bawah 1 detik untuk file operasional menunjukkan sistem layak digunakan dalam lingkungan kerja sehari-hari.

5. **Fitur keamanan berfungsi dengan baik** — autentikasi berbasis session, password hashing (bcrypt), CSRF token, validasi MIME type, dan PDO prepared statement berhasil melindungi sistem dari ancaman umum seperti SQL Injection, XSS, dan upload file berbahaya.

6. **Hipotesis penelitian terbukti** — implementasi sistem keamanan file berbasis web menggunakan algoritma AES-128 Counter Mode mampu melakukan proses enkripsi dan dekripsi dokumen operasional PT Adhikari Eka Nusantara dengan tingkat keamanan yang memadai dan performa yang efisien.

7. **Sistem siap diimplementasikan** pada lingkungan operasional PT Adhikari Eka Nusantara untuk melindungi dokumen sensitif perusahaan dari akses pihak yang tidak berwenang.

---

## 5.2 Saran

Berdasarkan hasil penelitian dan keterbatasan yang ditemukan selama proses pengembangan, penulis memberikan saran sebagai berikut:

### 5.2.1 Saran untuk Perusahaan (PT Adhikari Eka Nusantara)

1. **Implementasi sistem** pada server produksi perusahaan dengan konfigurasi HTTPS (SSL/TLS) untuk keamanan komunikasi data antara browser dan server.

2. **Pelatihan pengguna** bagi karyawan yang berwenang mengakses sistem, khususnya mengenai pentingnya menjaga kerahasiaan AES Key dan IV.

3. **Kebijakan backup** — lakukan backup berkala terhadap database metadata enkripsi (key, IV) secara terpisah dari file terenkripsi.

4. **Audit berkala** — tinjau riwayat aktivitas sistem secara rutin melalui modul Activity Log untuk mendeteksi akses mencurigakan.

### 5.2.2 Saran untuk Pengembangan Sistem Lebih Lanjut

1. **Peningkatan keamanan kunci** — implementasikan manajemen kunci (key management) yang lebih advanced, seperti penyimpanan key di Hardware Security Module (HSM) atau enkripsi key dengan master key.

2. **Dukungan file lebih banyak** — tambahkan format file lain yang digunakan operasional perusahaan, seperti CSV, PPT, dan RAR.

3. **Enkripsi folder** — kembangkan fitur enkripsi batch untuk seluruh isi folder sekaligus, bukan hanya per file.

4. **Two-Factor Authentication (2FA)** — tambahkan lapisan autentikasi kedua (OTP via email/SMS) untuk meningkatkan keamanan akses.

5. **API Integration** — sediakan REST API agar sistem dapat diintegrasikan dengan aplikasi lain di lingkungan perusahaan.

6. **Cloud storage** — kembangkan modul penyimpanan terenkripsi ke cloud storage (Google Drive, AWS S3) sebagai backup off-site.

7. **Peningkatan performa** — implementasikan enkripsi multi-thread untuk file berukuran sangat besar (> 100 MB) guna meningkatkan throughput.

8. **Notifikasi real-time** — tambahkan notifikasi email atau push notification setiap kali terjadi aktivitas enkripsi/dekripsi pada file sensitif.

### 5.2.3 Saran untuk Penelitian Selanjutnya

1. Bandingkan performa **AES-128-CTR** dengan mode operasi lain seperti **AES-128-GCM** dan **AES-256-CBC** pada dataset dan lingkungan yang sama.

2. Lakukan pengujian **keamanan kriptografi** formal, seperti analisis entropy ciphertext dan uji serangan known-plaintext.

3. Uji sistem pada **lingkungan produksi** dengan beban concurrent users untuk mengukur performa under load.

4. Kembangkan sistem serupa pada platform **mobile** (Android/iOS) untuk enkripsi file di perangkat bergerak.

5. Integrasikan **digital signature** pada file terenkripsi untuk memastikan autentikasi dan non-repudiasi.

---

## 5.3 Keterbatasan Penelitian

Penelitian ini memiliki beberapa keterbatasan:

1. Pengujian performa dilakukan pada lingkungan **localhost**, belum pada server produksi dengan beban jaringan nyata.

2. Dataset pengujian menggunakan **file simulasi**, bukan file operasional aktual perusahaan (karena kerahasiaan data).

3. Pengujian keamanan terbatas pada **fungsionalitas sistem**, belum melibatkan penetration testing oleh pihak ketiga.

4. Sistem belum diuji pada kondisi **concurrent access** (banyak pengguna bersamaan).

5. Ukuran file pengujian maksimum **1 MB** — belum menguji performa pada file sangat besar (> 100 MB).

---

*Catatan akhir:*

> Ucapkan terima kasih kepada pembimbing, PT Adhikari Eka Nusantara, Universitas Budi Luhur, dan pihak-pihak yang mendukung penelitian. Sesuaikan dengan format penulisan skripsi yang ditetapkan program studi.

---

**Contoh paragraf penutup (opsional):**

Demikian penelitian ini disusun sebagai implementasi sistem keamanan file berbasis web menggunakan algoritma AES-128 Counter Mode. Penulis menyadari masih terdapat kekurangan dalam penulisan ini, oleh karena itu kritik dan saran yang bersifat membangun sangat penulis harapkan untuk perbaikan di masa mendatang.

Jakarta, [Bulan Tahun 2026]

Penulis,

**Ahmad Atha Fadhilah**  
NIM: 2111510422
