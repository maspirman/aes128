# Use Case Diagram — Lengkap

**Sistem Keamanan File AES-128-CTR**  
**PT Adhikari Eka Nusantara** | PositifKreatif.id

---

## 1. Aktor

| Aktor | Deskripsi |
|-------|-----------|
| **Admin** | Pengguna dengan hak akses penuh: kelola file, user, dan seluruh modul |
| **Peneliti** | Pengguna operasional: upload, enkripsi, dekripsi, pengujian (tanpa hapus file & kelola user) |

---

## 2. Diagram Use Case Utama

```mermaid
flowchart TB
    subgraph Actors
        A((Admin))
        P((Peneliti))
    end

    subgraph Auth["Autentikasi"]
        UC01[UC-01 Login]
        UC02[UC-02 Logout]
    end

    subgraph Dashboard["Dashboard & Monitoring"]
        UC03[UC-03 Lihat Dashboard]
        UC09[UC-09 Lihat Riwayat Aktivitas]
    end

    subgraph FileMgmt["Manajemen File"]
        UC04[UC-04 Upload File]
        UC05[UC-05 Hapus File]
        UC13[UC-13 Lihat Daftar File]
        UC12[UC-12 Download File Terenkripsi]
    end

    subgraph Crypto["Enkripsi & Dekripsi"]
        UC06[UC-06 Enkripsi File]
        UC07[UC-07 Dekripsi File]
        UC08[UC-08 Download File Hasil Dekripsi]
    end

    subgraph UserMgmt["Manajemen User"]
        UC14[UC-14 Kelola User]
        UC15[UC-15 Tambah User]
        UC16[UC-16 Ubah Role User]
        UC17[UC-17 Hapus User]
    end

    subgraph Research["Modul Penelitian"]
        UC10[UC-10 Jalankan Pengujian AES-128]
        UC18[UC-18 Lihat Perbandingan Performa]
        UC11[UC-11 Generate Laporan PDF]
    end

    A --> UC01 & UC02 & UC03 & UC04 & UC05 & UC06 & UC07 & UC08
    A --> UC09 & UC10 & UC11 & UC12 & UC13 & UC14 & UC15 & UC16 & UC17 & UC18

    P --> UC01 & UC02 & UC03 & UC04 & UC06 & UC07 & UC08
    P --> UC09 & UC10 & UC11 & UC12 & UC13 & UC18
```

---

## 3. Diagram Relasi Use Case (Include & Extend)

```mermaid
flowchart LR
    UC01[UC-01 Login]
    UC03[UC-03 Dashboard]
    UC04[UC-04 Upload]
    UC06[UC-06 Enkripsi]
    UC07[UC-07 Dekripsi]
    UC08[UC-08 Download Dekripsi]
    UC10[UC-10 Pengujian]
    UC14[UC-14 Kelola User]
    UC15[UC-15 Tambah User]

    UC04 -.->|"<<include>> Validasi File"| V1[Validasi Ekstensi & MIME]
    UC06 -.->|"<<include>> Generate Key/IV"| V2[Generate AES Key & IV]
    UC06 -.->|"<<include>>"| V3[Simpan ke encrypted/]
    UC07 -.->|"<<include>>"| V4[Baca Key & IV]
    UC08 -.->|"<<extend>>"| UC07
    UC10 -.->|"<<include>>"| V2
    UC14 -.->|"<<include>>"| UC15
    UC03 -.->|"<<include>>"| UC01
```

---

## 4. Daftar Use Case Lengkap

| ID | Use Case | Aktor | Prioritas | Deskripsi Singkat |
|----|----------|-------|:---------:|-------------------|
| UC-01 | Login | Admin, Peneliti | Tinggi | Autentikasi username & password |
| UC-02 | Logout | Admin, Peneliti | Tinggi | Keluar sistem, hapus session |
| UC-03 | Lihat Dashboard | Admin, Peneliti | Sedang | Statistik file, grafik bulanan, aktivitas terbaru |
| UC-04 | Upload File | Admin, Peneliti | Tinggi | Upload PDF, DOCX, XLSX, JPG, PNG, ZIP (max 100 MB) |
| UC-05 | Hapus File | Admin | Sedang | Hapus file dari server & database |
| UC-06 | Enkripsi File | Admin, Peneliti | Tinggi | Enkripsi AES-128-CTR, simpan `.enc` + metadata |
| UC-07 | Dekripsi File | Admin, Peneliti | Tinggi | Dekripsi dengan key & IV (auto/manual) |
| UC-08 | Download File Hasil Dekripsi | Admin, Peneliti | Tinggi | Unduh file asli setelah dekripsi |
| UC-09 | Lihat Riwayat Aktivitas | Admin, Peneliti | Sedang | Audit log upload, enkripsi, dekripsi, download |
| UC-10 | Jalankan Pengujian AES-128 | Admin, Peneliti | Sedang | Benchmark 7 file simulasi |
| UC-11 | Generate Laporan PDF | Admin, Peneliti | Rendah | Export hasil pengujian ke PDF |
| UC-12 | Download File Terenkripsi | Admin, Peneliti | Sedang | Unduh file `.enc` dari Manajemen File |
| UC-13 | Lihat Daftar File | Admin, Peneliti | Tinggi | Tabel file + status (uploaded/encrypted/decrypted) |
| UC-14 | Kelola User | Admin | Sedang | Halaman manajemen user |
| UC-15 | Tambah User | Admin | Sedang | Buat akun baru dengan role |
| UC-16 | Ubah Role User | Admin | Sedang | Ubah Admin ↔ Peneliti |
| UC-17 | Hapus User | Admin | Rendah | Hapus akun (kecuali diri sendiri & admin terakhir) |
| UC-18 | Lihat Perbandingan Performa | Admin, Peneliti | Sedang | Chart throughput enkripsi vs dekripsi |

---

## 5. Matriks Hak Akses Role

| Use Case | Admin | Peneliti |
|----------|:-----:|:--------:|
| UC-01 Login | ✅ | ✅ |
| UC-02 Logout | ✅ | ✅ |
| UC-03 Lihat Dashboard | ✅ | ✅ |
| UC-04 Upload File | ✅ | ✅ |
| UC-05 Hapus File | ✅ | ❌ |
| UC-06 Enkripsi File | ✅ | ✅ |
| UC-07 Dekripsi File | ✅ | ✅ |
| UC-08 Download Hasil Dekripsi | ✅ | ✅ |
| UC-09 Riwayat Aktivitas | ✅ | ✅ |
| UC-10 Pengujian AES-128 | ✅ | ✅ |
| UC-11 Laporan PDF | ✅ | ✅ |
| UC-12 Download File Terenkripsi | ✅ | ✅ |
| UC-13 Lihat Daftar File | ✅ | ✅ |
| UC-14 Kelola User | ✅ | ❌ |
| UC-15 Tambah User | ✅ | ❌ |
| UC-16 Ubah Role User | ✅ | ❌ |
| UC-17 Hapus User | ✅ | ❌ |
| UC-18 Perbandingan Performa | ✅ | ✅ |

---

## 6. Spesifikasi Use Case Detail

### UC-01 — Login

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | Belum login / session expired |
| **Postcondition** | Session aktif, redirect ke dashboard |
| **Alur Normal** | 1. Buka `/login` → 2. Input username & password → 3. Sistem verifikasi `password_verify()` → 4. Set session → 5. Redirect dashboard |
| **Alur Alternatif** | 3a. Kredensial salah → pesan error, tetap di halaman login |
| **Alur Eksepsi** | CSRF invalid → redirect login dengan error |

---

### UC-04 — Upload File

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | Sudah login |
| **Postcondition** | File tersimpan di `uploads/`, record di `files` status `uploaded` |
| **Alur Normal** | 1. Pilih file → 2. Validasi ukuran (≤100 MB), ekstensi, MIME → 3. Generate nama unik → 4. `move_uploaded_file()` → 5. Insert DB → 6. Log aktivitas |
| **Alur Alternatif** | 2a. Format tidak diizinkan → error |
| **Include** | Validasi ekstensi (`Security::validateExtension`), validasi MIME (`Security::validateMime`) |

---

### UC-06 — Enkripsi File

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | Ada file berstatus `uploaded` |
| **Postcondition** | Ciphertext di `encrypted/`, log di `encryption_logs`, status file `encrypted` |
| **Alur Normal** | 1. Pilih file → 2. Konfirmasi SweetAlert → 3. `AES::encryptFile()` generate key & IV → 4. Simpan `.enc` → 5. Insert `encryption_logs` → 6. Update status → 7. Tampilkan key, IV, ukuran, waktu |
| **Include** | Generate AES-128 key, Generate IV, `openssl_encrypt` AES-128-CTR |

---

### UC-07 — Dekripsi File

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | Ada file terenkripsi di `encryption_logs` |
| **Postcondition** | Plaintext sementara di `uploads/decrypted/`, `decryption_time` terupdate |
| **Alur Normal** | 1. Pilih file terenkripsi → 2. Key & IV auto-fill dari DB → 3. Konfirmasi → 4. `AES::decryptFile()` → 5. Simpan hasil → 6. Tampilkan link download |
| **Alur Alternatif** | 4a. Key/IV salah → error dekripsi gagal |
| **Extend** | UC-08 Download File Hasil Dekripsi |

---

### UC-12 — Download File Terenkripsi

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | File berstatus `encrypted`, ciphertext ada di server |
| **Postcondition** | File `.enc` terunduh ke client, aktivitas tercatat |
| **Alur Normal** | 1. Buka Manajemen File → 2. Klik tombol download pada baris terenkripsi → 3. Sistem ambil path dari `encryption_logs` → 4. Stream file sebagai `{nama_asli}.enc` |

---

### UC-14 — Kelola User

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin |
| **Precondition** | Login sebagai Admin |
| **Postcondition** | — |
| **Alur Normal** | 1. Buka `/users` → 2. Lihat daftar user → 3. Lakukan UC-15 / UC-16 / UC-17 |
| **Include** | UC-15 Tambah User |
| **Alur Eksepsi** | Aktor bukan Admin → redirect dashboard, akses ditolak |

---

### UC-15 — Tambah User

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin |
| **Precondition** | Login sebagai Admin |
| **Postcondition** | User baru tersimpan di `users` |
| **Alur Normal** | 1. Isi nama, username, password, role → 2. Validasi (username unik, password ≥6 karakter) → 3. `password_hash()` → 4. Insert DB |
| **Alur Alternatif** | 2a. Username sudah ada → error |

---

### UC-10 — Jalankan Pengujian AES-128

| Item | Keterangan |
|------|------------|
| **Aktor** | Admin, Peneliti |
| **Precondition** | Dataset simulasi tersedia di `uploads/pengujian/` |
| **Postcondition** | 7 record di `pengujian_logs` dengan waktu enkripsi/dekripsi |
| **Alur Normal** | 1. Klik Jalankan Pengujian → 2. Loop 7 file → 3. Enkripsi & dekripsi → 4. Hitung throughput → 5. Simpan hasil |
| **Include** | UC-06 (proses enkripsi), proses dekripsi |

---

## 7. Diagram Use Case per Modul

### 7.1 Modul Autentikasi & User

```mermaid
flowchart LR
    Admin((Admin))
    Peneliti((Peneliti))

    subgraph Sistem
        L[Login]
        O[Logout]
        KU[Kelola User]
        TU[Tambah User]
        UR[Ubah Role]
        HU[Hapus User]
    end

    Admin --> L & O & KU & TU & UR & HU
    Peneliti --> L & O
    KU --> TU
```

### 7.2 Modul Keamanan File

```mermaid
flowchart LR
    User((Admin / Peneliti))

    subgraph Sistem
        UP[Upload File]
        LF[Lihat Daftar File]
        EN[Enkripsi File]
        DE[Dekripsi File]
        DD[Download Dekripsi]
        DT[Download Terenkripsi]
        HF[Hapus File]
    end

    User --> UP & LF & EN & DE & DD & DT
    Admin((Admin)) --> HF
    DE -.-> DD
```

---

## 8. Pemetaan Use Case → Route

| Use Case | Route | Method |
|----------|-------|--------|
| UC-01 Login | `/login` | GET, POST |
| UC-02 Logout | `/logout` | GET |
| UC-03 Dashboard | `/dashboard` | GET |
| UC-04 Upload | `/files/upload` | POST |
| UC-05 Hapus File | `/files/delete` | POST |
| UC-06 Enkripsi | `/encrypt` | GET, POST |
| UC-07 Dekripsi | `/decrypt` | GET, POST |
| UC-08 Download Dekripsi | `/download` | GET |
| UC-09 Riwayat | `/activity` | GET |
| UC-10 Pengujian | `/pengujian/run` | POST |
| UC-11 Laporan PDF | `/pengujian/report` | GET |
| UC-12 Download Terenkripsi | `/files/download` | GET |
| UC-13 Daftar File | `/files` | GET |
| UC-14–17 Kelola User | `/users` | GET, POST |
| UC-18 Performa | `/pengujian/performance` | GET |
