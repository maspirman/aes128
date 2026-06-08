-- Migration v1.1: tambah aktivitas Manajemen User
USE aes128_security;

ALTER TABLE activity_logs
    MODIFY aktivitas ENUM(
        'Upload File',
        'Enkripsi File',
        'Dekripsi File',
        'Download File',
        'Manajemen User'
    ) NOT NULL;
