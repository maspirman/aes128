# ERD (Entity Relationship Diagram) — Lengkap

**Sistem Keamanan File AES-128-CTR**  
**PT Adhikari Eka Nusantara** | PositifKreatif.id

Database: `aes128_security` (MySQL 8.0, InnoDB, utf8mb4_unicode_ci)

---

## 1. Diagram ERD

```mermaid
erDiagram
    users ||--o{ encryption_logs : "melakukan enkripsi"
    users ||--o{ activity_logs : "menghasilkan aktivitas"
    users ||--o{ pengujian_logs : "menjalankan pengujian"
    files ||--o{ encryption_logs : "memiliki log enkripsi"

    users {
        INT_UNSIGNED id PK "AUTO_INCREMENT"
        VARCHAR_100 nama "NOT NULL"
        VARCHAR_50 username UK "NOT NULL, UNIQUE"
        VARCHAR_255 password "NOT NULL, bcrypt hash"
        ENUM role "Admin | Peneliti, DEFAULT Peneliti"
        DATETIME created_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
    }

    files {
        INT_UNSIGNED id PK "AUTO_INCREMENT"
        VARCHAR_255 nama_file "NOT NULL, nama unik di server"
        VARCHAR_255 nama_asli "NOT NULL, nama asli user"
        BIGINT_UNSIGNED ukuran "NOT NULL, bytes"
        VARCHAR_100 tipe_file "NOT NULL, MIME type"
        VARCHAR_500 lokasi_file "NOT NULL, path relatif uploads/"
        ENUM status "uploaded | encrypted | decrypted"
        DATETIME created_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
    }

    encryption_logs {
        INT_UNSIGNED id PK "AUTO_INCREMENT"
        INT_UNSIGNED file_id FK "NOT NULL → files.id"
        INT_UNSIGNED user_id FK "NOT NULL → users.id"
        VARCHAR_64 aes_key "NOT NULL, Base64"
        VARCHAR_64 iv "NOT NULL, Base64"
        VARCHAR_500 encrypted_path "path relatif encrypted/"
        BIGINT_UNSIGNED original_size "bytes"
        BIGINT_UNSIGNED encrypted_size "bytes"
        DECIMAL_10_4 encryption_time "detik"
        DECIMAL_10_4 decryption_time "detik, nullable"
        DATETIME created_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
    }

    activity_logs {
        INT_UNSIGNED id PK "AUTO_INCREMENT"
        INT_UNSIGNED user_id FK "NOT NULL → users.id"
        ENUM aktivitas "Upload | Enkripsi | Dekripsi | Download File"
        TEXT keterangan "detail aktivitas"
        VARCHAR_45 ip_address "IPv4/IPv6"
        DATETIME created_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
    }

    pengujian_logs {
        INT_UNSIGNED id PK "AUTO_INCREMENT"
        INT_UNSIGNED user_id FK "NOT NULL → users.id"
        VARCHAR_255 nama_file "NOT NULL"
        BIGINT_UNSIGNED ukuran "NOT NULL, bytes"
        DECIMAL_10_4 encryption_time "NOT NULL, detik"
        DECIMAL_10_4 decryption_time "NOT NULL, detik"
        ENUM status "Berhasil | Gagal"
        DATETIME created_at "NOT NULL, DEFAULT CURRENT_TIMESTAMP"
    }
```

---

## 2. Matriks Relasi

| No | Entitas Asal | Kardinalitas | Entitas Tujuan | Foreign Key | On Delete | Keterangan |
|----|--------------|:------------:|----------------|-------------|-----------|------------|
| 1 | `users` | 1 : N | `encryption_logs` | `encryption_logs.user_id` | CASCADE | Satu user dapat melakukan banyak enkripsi |
| 2 | `users` | 1 : N | `activity_logs` | `activity_logs.user_id` | CASCADE | Satu user menghasilkan banyak log aktivitas |
| 3 | `users` | 1 : N | `pengujian_logs` | `pengujian_logs.user_id` | CASCADE | Satu user dapat menjalankan banyak pengujian |
| 4 | `files` | 1 : N | `encryption_logs` | `encryption_logs.file_id` | CASCADE | Satu file dapat memiliki banyak riwayat enkripsi |

> **Catatan:** Relasi `files` ↔ `encryption_logs` bersifat 1:N di level database. Pada praktik aplikasi, satu file biasanya dienkripsi sekali (status berubah `uploaded` → `encrypted`).

---

## 3. Spesifikasi Entitas

### 3.1 `users`

Menyimpan akun pengguna sistem.

| Atribut | Tipe | Constraint | Deskripsi |
|---------|------|------------|-----------|
| `id` | INT UNSIGNED | PK, AI | Identitas unik user |
| `nama` | VARCHAR(100) | NOT NULL | Nama lengkap |
| `username` | VARCHAR(50) | NOT NULL, UNIQUE | Login username |
| `password` | VARCHAR(255) | NOT NULL | Hash bcrypt (`password_hash`) |
| `role` | ENUM | NOT NULL | `Admin` atau `Peneliti` |
| `created_at` | DATETIME | NOT NULL | Waktu registrasi |

**Nilai ENUM `role`:**
- `Admin` — akses penuh + hapus file + kelola user
- `Peneliti` — upload, enkripsi, dekripsi, pengujian

---

### 3.2 `files`

Metadata file yang diupload pengguna. File fisik disimpan di folder `uploads/`.

| Atribut | Tipe | Constraint | Deskripsi |
|---------|------|------------|-----------|
| `id` | INT UNSIGNED | PK, AI | Identitas unik file |
| `nama_file` | VARCHAR(255) | NOT NULL | Nama unik server (`file_xxx.pdf`) |
| `nama_asli` | VARCHAR(255) | NOT NULL | Nama asli dari user |
| `ukuran` | BIGINT UNSIGNED | NOT NULL | Ukuran dalam byte |
| `tipe_file` | VARCHAR(100) | NOT NULL | MIME type (fileinfo) |
| `lokasi_file` | VARCHAR(500) | NOT NULL | Path relatif, mis. `uploads/file_xxx.pdf` |
| `status` | ENUM | NOT NULL | Siklus hidup file |
| `created_at` | DATETIME | NOT NULL | Waktu upload |

**Nilai ENUM `status`:**

| Status | Arti |
|--------|------|
| `uploaded` | Baru diupload, siap dienkripsi |
| `encrypted` | Sudah dienkripsi, ciphertext di `encrypted/` |
| `decrypted` | Sudah pernah didekripsi |

---

### 3.3 `encryption_logs`

Metadata proses enkripsi AES-128-CTR. File ciphertext disimpan di folder `encrypted/`.

| Atribut | Tipe | Constraint | Deskripsi |
|---------|------|------------|-----------|
| `id` | INT UNSIGNED | PK, AI | Identitas log |
| `file_id` | INT UNSIGNED | FK → files | File yang dienkripsi |
| `user_id` | INT UNSIGNED | FK → users | User yang melakukan enkripsi |
| `aes_key` | VARCHAR(64) | NOT NULL | Kunci AES 128-bit (Base64) |
| `iv` | VARCHAR(64) | NOT NULL | Initialization Vector (Base64) |
| `encrypted_path` | VARCHAR(500) | NULL | Path relatif, mis. `encrypted/file_xxx.enc` |
| `original_size` | BIGINT UNSIGNED | DEFAULT 0 | Ukuran plaintext (byte) |
| `encrypted_size` | BIGINT UNSIGNED | DEFAULT 0 | Ukuran ciphertext (byte) |
| `encryption_time` | DECIMAL(10,4) | NULL | Durasi enkripsi (detik) |
| `decryption_time` | DECIMAL(10,4) | NULL | Durasi dekripsi terakhir (detik) |
| `created_at` | DATETIME | NOT NULL | Waktu enkripsi |

---

### 3.4 `activity_logs`

Audit trail seluruh aktivitas pengguna.

| Atribut | Tipe | Constraint | Deskripsi |
|---------|------|------------|-----------|
| `id` | INT UNSIGNED | PK, AI | Identitas log |
| `user_id` | INT UNSIGNED | FK → users | Pelaku aktivitas |
| `aktivitas` | ENUM | NOT NULL | Jenis aktivitas |
| `keterangan` | TEXT | NULL | Detail (nama file, waktu proses, dll.) |
| `ip_address` | VARCHAR(45) | NULL | IP client |
| `created_at` | DATETIME | NOT NULL | Waktu aktivitas |

**Nilai ENUM `aktivitas`:**
- `Upload File`
- `Enkripsi File`
- `Dekripsi File`
- `Download File`

---

### 3.5 `pengujian_logs`

Hasil pengujian performa enkripsi/dekripsi pada dataset simulasi (modul penelitian).

| Atribut | Tipe | Constraint | Deskripsi |
|---------|------|------------|-----------|
| `id` | INT UNSIGNED | PK, AI | Identitas log |
| `user_id` | INT UNSIGNED | FK → users | User yang menjalankan pengujian |
| `nama_file` | VARCHAR(255) | NOT NULL | Nama file uji |
| `ukuran` | BIGINT UNSIGNED | NOT NULL | Ukuran file uji (byte) |
| `encryption_time` | DECIMAL(10,4) | NOT NULL | Waktu enkripsi (detik) |
| `decryption_time` | DECIMAL(10,4) | NOT NULL | Waktu dekripsi (detik) |
| `status` | ENUM | NOT NULL | `Berhasil` atau `Gagal` |
| `created_at` | DATETIME | NOT NULL | Waktu pengujian |

---

## 4. Pemetaan Data Fisik (File System)

| Lokasi DB | Folder Fisik | Isi |
|-----------|--------------|-----|
| `files.lokasi_file` | `uploads/` | File plaintext hasil upload |
| `encryption_logs.encrypted_path` | `encrypted/` | File ciphertext (`.enc`) |
| — | `uploads/decrypted/` | File sementara hasil dekripsi |
| — | `uploads/pengujian/` | File dataset pengujian |
| — | `encrypted/pengujian/` | Ciphertext hasil pengujian |

---

## 5. Diagram Alur Data (Konseptual)

```mermaid
flowchart LR
    subgraph Input
        U[User Upload]
    end

    subgraph Database
        F[(files)]
        EL[(encryption_logs)]
        AL[(activity_logs)]
        PL[(pengujian_logs)]
        US[(users)]
    end

    subgraph Storage
        UP[uploads/]
        ENC[encrypted/]
        DEC[uploads/decrypted/]
    end

    U --> UP
    U --> F
    F --> EL
    UP --> ENC
    EL --> ENC
    ENC --> DEC
    US --> AL
    US --> EL
    US --> PL
    F --> AL
```

---

## 6. Integritas Referensial

```sql
-- encryption_logs
FOREIGN KEY (file_id) REFERENCES files(id) ON DELETE CASCADE
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE

-- activity_logs
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE

-- pengujian_logs
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
```

**Implikasi CASCADE:**
- Hapus user → semua log enkripsi, aktivitas, dan pengujian miliknya ikut terhapus
- Hapus file → semua `encryption_logs` terkait ikut terhapus

---

## 7. Indeks Implisit

| Tabel | Indeks | Tipe |
|-------|--------|------|
| `users` | `PRIMARY (id)` | Clustered |
| `users` | `UNIQUE (username)` | Unique |
| `files` | `PRIMARY (id)` | Clustered |
| `encryption_logs` | `PRIMARY (id)` | Clustered |
| `encryption_logs` | `FOREIGN KEY (file_id)` | Index |
| `encryption_logs` | `FOREIGN KEY (user_id)` | Index |
| `activity_logs` | `PRIMARY (id)` | Clustered |
| `activity_logs` | `FOREIGN KEY (user_id)` | Index |
| `pengujian_logs` | `PRIMARY (id)` | Clustered |
| `pengujian_logs` | `FOREIGN KEY (user_id)` | Index |
