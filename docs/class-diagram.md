# Class Diagram — Sistem Keamanan File AES-128-CTR

**PT Adhikari Eka Nusantara** | PositifKreatif.id

Dokumen ini menggambarkan struktur kelas aplikasi berbasis PHP MVC native sesuai implementasi di repository.

---

## 1. Diagram Kelas Keseluruhan (Overview)

```mermaid
classDiagram
    direction TB

    class Router {
        -routes: array
        +get(path, controller, method)
        +post(path, controller, method)
        +dispatch(uri, method)
    }

    class BaseController {
        #config: array
        +view(view, data)
        +viewPlain(view, data)
        +redirect(path)
        +requireAuth()
        +requireAdmin()
        +json(data, code)
        +validateCsrf() bool
    }

    class AuthController {
        -userModel: User
        +loginForm()
        +login()
        +logout()
    }

    class DashboardController {
        +index()
    }

    class FileController {
        -fileModel: FileModel
        -encryptionLog: EncryptionLog
        -activityLog: ActivityLog
        +index()
        +upload()
        +delete()
        +downloadEncrypted()
    }

    class EncryptionController {
        -fileModel: FileModel
        -encryptionLog: EncryptionLog
        -activityLog: ActivityLog
        +encryptForm()
        +encrypt()
        +decryptForm()
        +decrypt()
        +download()
    }

    class UserController {
        -userModel: User
        +index()
        +store()
        +updateRole()
        +delete()
    }

    class ActivityController {
        +index()
    }

    class PengujianController {
        -pengujianLog: PengujianLog
        -activityLog: ActivityLog
        -DATASET: array
        +index()
        +run()
        +performance()
        +report()
    }

    BaseController <|-- AuthController
    BaseController <|-- DashboardController
    BaseController <|-- FileController
    BaseController <|-- EncryptionController
    BaseController <|-- UserController
    BaseController <|-- ActivityController
    BaseController <|-- PengujianController

    Router ..> AuthController : dispatch
    Router ..> DashboardController : dispatch
    Router ..> FileController : dispatch
    Router ..> EncryptionController : dispatch
    Router ..> UserController : dispatch
    Router ..> ActivityController : dispatch
    Router ..> PengujianController : dispatch
```

---

## 2. Diagram Model (Data Access Layer)

```mermaid
classDiagram
    direction LR

    class Database {
        -instance: PDO$
        +getConnection() PDO$
    }

    class User {
        -db: PDO
        +findByUsername(username) array
        +findById(id) array
        +getAll() array
        +create(data) int
        +usernameExists(username, excludeId) bool
        +updateRole(id, role) bool
        +updatePassword(id, hashedPassword) bool
        +countByRole(role) int
        +delete(id) bool
    }

    class FileModel {
        -db: PDO
        +create(data) int
        +findById(id) array
        +getAll() array
        +getByStatus(status) array
        +updateStatus(id, status) bool
        +countAll() int
        +countByStatus(status) int
        +delete(id) bool
    }

    class EncryptionLog {
        -db: PDO
        +create(data) int
        +findByFileId(fileId) array
        +findById(id) array
        +getEncryptedFiles() array
        +updateDecryptionTime(id, time) bool
        +getMonthlyEncryptionStats() array
        +getMonthlyDecryptionStats() array
    }

    class ActivityLog {
        -db: PDO
        +create(userId, aktivitas, keterangan) int
        +getAll(limit) array
        +countAll() int
    }

    class PengujianLog {
        -db: PDO
        +create(data) int
        +getAll() array
        +getLatest(userId) array
        +clearByUser(userId) bool
        +getStats() array
    }

    Database <.. User : uses
    Database <.. FileModel : uses
    Database <.. EncryptionLog : uses
    Database <.. ActivityLog : uses
    Database <.. PengujianLog : uses

    User "1" --> "0..*" EncryptionLog : user_id
    User "1" --> "0..*" ActivityLog : user_id
    User "1" --> "0..*" PengujianLog : user_id
    FileModel "1" --> "0..*" EncryptionLog : file_id
```

---

## 3. Diagram Helper / Utility

```mermaid
classDiagram
    direction TB

    class AES {
        -CIPHER: string
        -KEY_LENGTH: int
        -IV_LENGTH: int
        +generateKey() string
        +generateIV() string
        +encrypt(data, key, iv) string
        +decrypt(data, key, iv) string
        +encryptFile(sourcePath, destPath) array
        +decryptFile(sourcePath, destPath, keyB64, ivB64) array
    }

    class Security {
        +escape(value) string
        +getClientIp() string
        +validateExtension(filename, allowed) bool
        +validateMime(filepath, allowedMimes) bool
        +formatBytes(bytes) string
        +generateUniqueFilename(originalName) string
        +calcThroughput(bytes, seconds) array
        +formatThroughput(bytes, seconds) string
    }

    class Session {
        +start()
        +set(key, value)
        +get(key, default)
        +has(key) bool
        +remove(key)
        +destroy()
        +isLoggedIn() bool
        +userId() int
        +userRole() string
        +flash(key, value)
    }

    class CSRF {
        +generateToken() string
        +field() string
        +validate(token) bool
    }

    CSRF ..> Session : uses
```

---

## 4. Diagram Relasi Controller — Model — Helper

```mermaid
classDiagram
    direction TB

    class EncryptionController
    class FileController
    class AuthController
    class UserController
    class PengujianController
    class DashboardController

    class FileModel
    class EncryptionLog
    class User
    class ActivityLog
    class PengujianLog

    class AES
    class Security
    class Session
    class CSRF

    AuthController --> User
    FileController --> FileModel
    FileController --> EncryptionLog
    FileController --> ActivityLog
    FileController --> Security
    FileController --> Session

    EncryptionController --> FileModel
    EncryptionController --> EncryptionLog
    EncryptionController --> ActivityLog
    EncryptionController --> AES
    EncryptionController --> Security
    EncryptionController --> Session

    UserController --> User
    UserController --> Session

    PengujianController --> PengujianLog
    PengujianController --> ActivityLog
    PengujianController --> AES

    DashboardController --> FileModel
    DashboardController --> EncryptionLog
    DashboardController --> ActivityLog

    BaseController ..> CSRF
    BaseController ..> Session
```

---

## 5. Deskripsi Kelas

### 5.1 Controller Layer

| Kelas | Tanggung Jawab |
|-------|----------------|
| `BaseController` | Kelas induk: render view, redirect, autentikasi, validasi CSRF |
| `AuthController` | Login, logout, manajemen session pengguna |
| `DashboardController` | Statistik file, grafik enkripsi/dekripsi bulanan, aktivitas terbaru |
| `FileController` | Upload, hapus (Admin), daftar file, download file terenkripsi |
| `EncryptionController` | Enkripsi AES-128-CTR, dekripsi, download hasil dekripsi |
| `UserController` | CRUD user & role (khusus Admin) |
| `ActivityController` | Menampilkan riwayat aktivitas sistem |
| `PengujianController` | Pengujian performa, perbandingan, generate laporan PDF |

### 5.2 Model Layer

| Kelas | Tabel DB | Tanggung Jawab |
|-------|----------|----------------|
| `User` | `users` | Autentikasi & manajemen akun |
| `FileModel` | `files` | Metadata file upload |
| `EncryptionLog` | `encryption_logs` | Metadata enkripsi (key, IV, path, waktu) |
| `ActivityLog` | `activity_logs` | Audit trail aktivitas pengguna |
| `PengujianLog` | `pengujian_logs` | Hasil benchmark AES-128-CTR |

### 5.3 Helper Layer

| Kelas | Tanggung Jawab |
|-------|----------------|
| `AES` | Enkripsi/dekripsi file & data dengan OpenSSL AES-128-CTR |
| `Security` | XSS escape, validasi file, format ukuran & throughput |
| `Session` | Wrapper PHP session (login state, flash message) |
| `CSRF` | Proteksi form POST dari serangan CSRF |
| `Database` | Singleton koneksi PDO MySQL |
| `Router` | Routing HTTP GET/POST ke controller action |

---

## 6. Pola Arsitektur

| Pola | Penerapan |
|------|-----------|
| **MVC** | Controller memproses request, Model akses DB, View render HTML |
| **Singleton** | `Database::getConnection()` — satu instance PDO |
| **Front Controller** | `index.php` → `Router::dispatch()` |
| **Template Method** | `BaseController::requireAuth()` / `requireAdmin()` dipakai turunan |
| **Static Utility** | `AES`, `Security`, `Session`, `CSRF` — method statis tanpa instansiasi |

---

## 7. Pemetaan Route → Controller

| HTTP | Route | Controller | Method |
|------|-------|------------|--------|
| GET | `/login` | AuthController | loginForm |
| POST | `/login` | AuthController | login |
| GET | `/logout` | AuthController | logout |
| GET | `/dashboard` | DashboardController | index |
| GET | `/files` | FileController | index |
| POST | `/files/upload` | FileController | upload |
| POST | `/files/delete` | FileController | delete |
| GET | `/files/download` | FileController | downloadEncrypted |
| GET | `/encrypt` | EncryptionController | encryptForm |
| POST | `/encrypt` | EncryptionController | encrypt |
| GET | `/decrypt` | EncryptionController | decryptForm |
| POST | `/decrypt` | EncryptionController | decrypt |
| GET | `/download` | EncryptionController | download |
| GET | `/users` | UserController | index |
| POST | `/users/store` | UserController | store |
| POST | `/users/role` | UserController | updateRole |
| POST | `/users/delete` | UserController | delete |
| GET | `/activity` | ActivityController | index |
| GET | `/pengujian` | PengujianController | index |
| POST | `/pengujian/run` | PengujianController | run |
| GET | `/pengujian/performance` | PengujianController | performance |
| GET | `/pengujian/report` | PengujianController | report |
