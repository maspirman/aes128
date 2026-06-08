# Sistem Keamanan File AES-128-CTR

**PT Adhikari Eka Nusantara** | PositifKreatif.id

Implementasi sistem keamanan file berbasis web menggunakan algoritma **Advanced Encryption Standard (AES)-128 Counter Mode** pada dokumen dan data operasional.

---

## Fitur

- Login & Session Management (Admin / Peneliti)
- Dashboard dengan statistik & grafik Chart.js
- Manajemen File (Upload PDF, DOCX, XLSX, JPG, PNG, ZIP — max 100 MB)
- Enkripsi File AES-128-CTR (openssl_encrypt)
- Dekripsi File AES-128-CTR (openssl_decrypt)
- Riwayat Aktivitas
- Modul Pengujian Skripsi + Laporan PDF (DomPDF)

## Teknologi

| Layer    | Stack                                      |
|----------|--------------------------------------------|
| Backend  | PHP Native 8.2+ (OOP, MVC sederhana)       |
| Database | MySQL 8                                    |
| Frontend | HTML5, Bootstrap 5, jQuery, DataTables     |
| Chart    | Chart.js                                   |
| Alert    | SweetAlert2                                |
| PDF      | DomPDF                                     |
| Server   | Apache (Laragon / XAMPP)                   |

## Struktur Folder

```
aes128/
├── index.php              # Entry point & router
├── install.php            # Script instalasi database
├── .htaccess              # URL rewriting
├── composer.json          # Dependency (DomPDF)
├── config/
│   ├── app.php            # Konfigurasi aplikasi
│   └── database.php       # Konfigurasi database
├── controllers/           # Controller (MVC)
├── models/                # Model (MVC)
├── helpers/               # Helper classes
├── views/                 # View templates (MVC)
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── uploads/               # File upload
├── encrypted/             # File terenkripsi
├── database/
│   └── schema.sql         # Skema & dummy data
└── docs/                  # Dokumentasi diagram
```

## Instalasi (Laragon)

### 1. Clone / Copy project

Letakkan folder `aes128` di `C:\laragon\www\aes128`

### 2. Install Composer dependencies

```bash
cd C:\laragon\www\aes128
composer install
```

### 3. Konfigurasi database

Edit `config/database.php` jika perlu:

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'aes128_security',
    'username' => 'root',
    'password' => '',
];
```

### 4. Jalankan instalasi

1. Start Laragon (Apache + MySQL)
2. Buka: `http://localhost/aes128/install.php`
3. Hapus `install.php` setelah selesai

### 5. Akses aplikasi

URL: `http://localhost/aes128/`

**Akun default:**

| Role     | Username  | Password     |
|----------|-----------|--------------|
| Admin    | admin     | admin123     |
| Peneliti | peneliti  | peneliti123  |

## Algoritma Enkripsi

- **Cipher:** AES-128-CTR
- **Key:** 128-bit (16 byte), di-generate dengan `random_bytes(16)`
- **IV:** 128-bit (16 byte), di-generate dengan `random_bytes(16)`
- **Fungsi:** `openssl_encrypt()` / `openssl_decrypt()`
- **Metadata disimpan:** encryption_key, iv, encrypted_filename, encryption_time

## Keamanan

- Session-based authentication
- CSRF token pada setiap form
- Password hashing (`password_hash` / `password_verify`)
- Validasi ekstensi & MIME type file
- PDO Prepared Statements (SQL Injection prevention)
- XSS filtering (`htmlspecialchars`)

## Dokumentasi

### Panduan & Skripsi

- [Panduan Penggunaan](docs/panduan-penggunaan.md)
- [Bab 2 — Landasan Teori](docs/bab-2-landasan-teori.md)
- [Bab 3 — Metodologi Penelitian](docs/bab-3-metodologi.md)
- [Bab 4 — Hasil dan Pengujian (Template)](docs/bab-4-hasil-pengujian.md)
- [Bab 5 — Penutup (Template)](docs/bab-5-penutup.md)

### Diagram & Deployment

- [Flowchart Sistem](docs/flowchart.md)
- [ERD Database](docs/erd.md)
- [Use Case Diagram](docs/use-case.md)
- [Activity Diagram](docs/activity-diagram.md)
- [Deployment Guide](docs/deployment-guide.md)

---

&copy; 2026 PT Adhikari Eka Nusantara | PositifKreatif.id
