# Deployment Guide

Panduan deployment Sistem Keamanan File AES-128-CTR untuk **XAMPP** dan **Hosting CPanel**.

---

## A. Deployment di XAMPP (Windows)

### Prasyarat

- XAMPP dengan PHP 8.2+ dan MySQL 8
- Composer terinstall
- Ekstensi PHP: `openssl`, `pdo_mysql`, `fileinfo`, `mbstring`

### Langkah-langkah

#### 1. Copy Project

```
Copy folder aes128 ke: C:\xampp\htdocs\aes128\
```

#### 2. Install Dependencies

```bash
cd C:\xampp\htdocs\aes128
composer install --no-dev
```

#### 3. Aktifkan mod_rewrite Apache

Edit `C:\xampp\apache\conf\httpd.conf`:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Pastikan `AllowOverride All` pada direktori htdocs:

```apache
<Directory "C:/xampp/htdocs">
    AllowOverride All
    Require all granted
</Directory>
```

Restart Apache via XAMPP Control Panel.

#### 4. Konfigurasi Database

Edit `config/database.php`:

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'aes128_security',
    'username' => 'root',
    'password' => '',  // default XAMPP kosong
];
```

Edit `config/app.php` jika perlu:

```php
'base_url' => '/aes128',
```

#### 5. Buat Database

**Opsi A — Via install.php (Recommended):**

1. Start Apache & MySQL di XAMPP
2. Buka `http://localhost/aes128/install.php`
3. Hapus `install.php` setelah selesai

**Opsi B — Manual via phpMyAdmin:**

1. Buka `http://localhost/phpmyadmin`
2. Import file `database/schema.sql`
3. Update password:
   ```sql
   UPDATE users SET password = '$2y$10$...' WHERE username = 'admin';
   ```
   (Gunakan install.php untuk generate hash otomatis)

#### 6. Set Permission Folder

Pastikan folder berikut writable:

```
uploads/
encrypted/
uploads/decrypted/
uploads/pengujian/
encrypted/pengujian/
```

Di Windows biasanya sudah writable secara default.

#### 7. Akses Aplikasi

```
http://localhost/aes128/
```

---

## B. Deployment di Laragon (Windows)

### Langkah-langkah

1. Copy folder ke `C:\laragon\www\aes128`
2. Laragon otomatis buat virtual host: `http://aes128.test`
3. Jika menggunakan virtual host, ubah `config/app.php`:
   ```php
   'base_url' => '',  // kosongkan jika di root virtual host
   ```
4. Jalankan `composer install`
5. Buka `http://aes128.test/install.php` atau `http://localhost/aes128/install.php`
6. Hapus `install.php`

---

## C. Deployment di Hosting CPanel

### Prasyarat Hosting

- PHP 8.2+
- MySQL 8 / MariaDB 10.6+
- Ekstensi: openssl, pdo_mysql, fileinfo, mbstring
- Composer access (via SSH atau Terminal CPanel)
- mod_rewrite aktif

### Langkah-langkah

#### 1. Upload File

Upload seluruh isi folder `aes128` ke hosting via:
- **File Manager** CPanel, atau
- **FTP/SFTP** (FileZilla)

**Struktur di hosting:**

```
public_html/aes128/     (subfolder)
-- atau --
public_html/            (root domain)
```

#### 2. Buat Database MySQL

1. Login CPanel → **MySQL Databases**
2. Buat database: `username_aes128`
3. Buat user database dengan password kuat
4. Assign user ke database (ALL PRIVILEGES)

#### 3. Import Database

1. CPanel → **phpMyAdmin**
2. Pilih database yang dibuat
3. Tab **Import** → pilih `database/schema.sql`
4. Klik **Go**

> **Catatan:** Edit `schema.sql` — hapus baris `CREATE DATABASE` dan `USE` karena database sudah dibuat via CPanel.

#### 4. Konfigurasi Aplikasi

Edit `config/database.php`:

```php
return [
    'host'     => 'localhost',
    'dbname'   => 'username_aes128',
    'username' => 'username_dbuser',
    'password' => 'password_kuat_anda',
];
```

Edit `config/app.php`:

```php
'base_url' => '/aes128',  // sesuaikan path
```

#### 5. Install Composer (via SSH/Terminal)

```bash
cd ~/public_html/aes128
composer install --no-dev --optimize-autoloader
```

Jika SSH tidak tersedia:
- Install DomPDF secara manual
- Upload folder `vendor/` dari lokal

#### 6. Set Permission

Via File Manager atau SSH:

```bash
chmod 755 uploads/
chmod 755 encrypted/
chmod 755 uploads/decrypted/
chmod 755 uploads/pengujian/
chmod 755 encrypted/pengujian/
```

#### 7. Konfigurasi .htaccess

Pastikan file `.htaccess` ada di root project. CPanel biasanya sudah support mod_rewrite.

Jika di subfolder, pastikan `RewriteBase` ditambahkan:

```apache
RewriteEngine On
RewriteBase /aes128/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### 8. Update Password User

Akses `https://domainanda.com/aes128/install.php` sekali untuk set password, lalu **hapus file install.php**.

Atau manual via phpMyAdmin:

```php
<?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
```

Copy hash ke database.

#### 9. Keamanan Produksi

- [ ] Hapus `install.php`
- [ ] Set `display_errors = Off` di php.ini
- [ ] Gunakan HTTPS (SSL via CPanel → SSL/TLS)
- [ ] Ganti password default admin & peneliti
- [ ] Backup database rutin via CPanel → Backup

#### 10. Akses Aplikasi

```
https://domainanda.com/aes128/
```

---

## Troubleshooting

| Masalah                     | Solusi                                           |
|-----------------------------|--------------------------------------------------|
| 404 pada semua halaman      | Aktifkan mod_rewrite, cek .htaccess              |
| Database connection error   | Cek kredensial di config/database.php            |
| Upload gagal                | Cek permission folder uploads/, cek upload_max_filesize di php.ini |
| DomPDF error                | Jalankan `composer install`, cek folder vendor/  |
| CSS/JS tidak load           | Cek base_url di config/app.php                   |
| Session tidak tersimpan     | Cek session.save_path di php.ini                 |
| Enkripsi gagal              | Pastikan ekstensi openssl aktif                  |

### Cek Ekstensi PHP

Buat file `phpinfo.php`:

```php
<?php phpinfo();
```

Akses via browser, cari: openssl, pdo_mysql, fileinfo. **Hapus file setelah dicek.**

---

## Konfigurasi php.ini (Upload 100 MB)

```ini
upload_max_filesize = 100M
post_max_size = 105M
max_execution_time = 300
memory_limit = 256M
```

Di CPanel: **MultiPHP INI Editor** → pilih domain → edit nilai di atas.

---

&copy; 2026 PT Adhikari Eka Nusantara | PositifKreatif.id
