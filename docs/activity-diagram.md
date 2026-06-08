# Activity Diagram

## Activity Diagram: Proses Enkripsi File

```mermaid
flowchart TD
    start((●)) --> A[Pengguna memilih file]
    A --> B[Pengguna klik tombol Enkripsi]
    B --> C[Sistem validasi file]
    C --> D{File valid?}
    D -->|Tidak| E[Tampilkan pesan error]
    E --> end1((◉))
    D -->|Ya| F[Generate AES Key 128-bit]
    F --> G[Generate IV 128-bit]
    G --> H[Baca konten file plaintext]
    H --> I[Enkripsi dengan openssl_encrypt AES-128-CTR]
    I --> J[Simpan ciphertext ke folder encrypted/]
    J --> K[Simpan metadata ke encryption_logs]
    K --> L[Update status file menjadi encrypted]
    L --> M[Catat activity log]
    M --> N[Tampilkan hasil: ukuran, waktu, key, IV]
    N --> end2((◉))
```

## Activity Diagram: Proses Dekripsi File

```mermaid
flowchart TD
    start((●)) --> A[Pengguna pilih file terenkripsi]
    A --> B[Input AES Key dan IV]
    B --> C[Pengguna klik tombol Dekripsi]
    C --> D[Sistem ambil file dari encrypted/]
    D --> E{File ditemukan?}
    E -->|Tidak| F[Tampilkan error]
    F --> end1((◉))
    E -->|Ya| G[Dekripsi dengan openssl_decrypt AES-128-CTR]
    G --> H{Key & IV valid?}
    H -->|Tidak| I[Tampilkan error dekripsi gagal]
    I --> end1
    H -->|Ya| J[Simpan file plaintext]
    J --> K[Update decryption_time di DB]
    K --> L[Catat activity log]
    L --> M[Redirect download file]
    M --> end2((◉))
```

## Activity Diagram: Proses Pengujian AES-128 CTR

```mermaid
flowchart TD
    start((●)) --> A[Pengguna klik Jalankan Pengujian]
    A --> B[Sistem load dataset simulasi 7 file]
    B --> C{Loop setiap file}
    C --> D[Generate dummy file jika belum ada]
    D --> E[Enkripsi file AES-128-CTR]
    E --> F[Catat waktu enkripsi]
    F --> G[Dekripsi file AES-128-CTR]
    G --> H[Catat waktu dekripsi]
    H --> I[Bandingkan plaintext vs decrypted]
    I --> J{Integritas sama?}
    J -->|Ya| K[Status: Berhasil]
    J -->|Tidak| L[Status: Gagal]
    K --> M[Simpan ke pengujian_logs]
    L --> M
    M --> C
    C -->|Selesai| N[Tampilkan tabel hasil]
    N --> O{Generate PDF?}
    O -->|Ya| P[DomPDF generate laporan]
    P --> Q[Download PDF]
    Q --> end1((◉))
    O -->|Tidak| end1
```

## Activity Diagram: Login

```mermaid
flowchart TD
    start((●)) --> A[Tampilkan halaman login]
    A --> B[Input username & password]
    B --> C[Klik tombol Login]
    C --> D[Validasi CSRF token]
    D --> E{Token valid?}
    E -->|Tidak| F[Tampilkan error]
    F --> A
    E -->|Ya| G[Cari user di database]
    G --> H{User ditemukan?}
    H -->|Tidak| I[Error: credentials salah]
    I --> A
    H -->|Ya| J[password_verify]
    J --> K{Password benar?}
    K -->|Tidak| I
    K -->|Ya| L[Set session user]
    L --> M[Redirect ke Dashboard]
    M --> end1((◉))
```
