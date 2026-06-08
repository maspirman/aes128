# Flowchart Sistem

## Flowchart Utama Sistem Keamanan File AES-128-CTR

```mermaid
flowchart TD
    A([Start]) --> B[Buka Aplikasi Web]
    B --> C{Sudah Login?}
    C -->|Tidak| D[Halaman Login]
    D --> E[Input Username & Password]
    E --> F{Validasi Credentials}
    F -->|Gagal| D
    F -->|Berhasil| G[Dashboard]
    C -->|Ya| G

    G --> H{Pilih Menu}
    H --> I[Manajemen File]
    H --> J[Enkripsi File]
    H --> K[Dekripsi File]
    H --> L[Riwayat Aktivitas]
    H --> M[Pengujian AES-128]
    H --> N[Logout]

    I --> I1[Upload File]
    I1 --> I2{Validasi File}
    I2 -->|Gagal| I3[Tampilkan Error]
    I2 -->|Berhasil| I4[Simpan ke uploads/]
    I4 --> I5[Catat Activity Log]
    I5 --> G

    J --> J1[Pilih File]
    J1 --> J2[Generate Key 128-bit]
    J2 --> J3[Generate IV 128-bit]
    J3 --> J4[Enkripsi AES-128-CTR]
    J4 --> J5[Simpan ke encrypted/]
    J5 --> J6[Simpan Metadata ke DB]
    J6 --> J7[Catat Activity Log]
    J7 --> G

    K --> K1[Pilih File Terenkripsi]
    K1 --> K2[Input Key & IV]
    K2 --> K3[Dekripsi AES-128-CTR]
    K3 --> K4{Berhasil?}
    K4 -->|Ya| K5[Download File]
    K4 -->|Tidak| K6[Tampilkan Error]
    K5 --> K7[Catat Activity Log]
    K6 --> G
    K7 --> G

    M --> M1[Jalankan Pengujian]
    M1 --> M2[Enkripsi & Dekripsi Dataset]
    M2 --> M3[Verifikasi Integritas]
    M3 --> M4[Tampilkan Hasil]
    M4 --> M5{Generate PDF?}
    M5 -->|Ya| M6[Download Laporan PDF]
    M5 -->|Tidak| G
    M6 --> G

    N --> O[Hapus Session]
    O --> D
```

## Flowchart Proses Enkripsi

```mermaid
flowchart LR
    A[File Plaintext] --> B[Generate AES Key 128-bit]
    B --> C[Generate IV 128-bit]
    C --> D[openssl_encrypt AES-128-CTR]
    D --> E[File Ciphertext]
    E --> F[Simpan ke encrypted/]
    F --> G[Simpan Key, IV, Metadata ke DB]
```

## Flowchart Proses Dekripsi

```mermaid
flowchart LR
    A[File Ciphertext] --> B[Ambil Key & IV]
    B --> C[openssl_decrypt AES-128-CTR]
    C --> D{Key Valid?}
    D -->|Ya| E[File Plaintext]
    D -->|Tidak| F[Error: Dekripsi Gagal]
    E --> G[Download File]
```
