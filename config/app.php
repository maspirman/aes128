<?php

return [
    'name'        => 'Sistem Keamanan File AES-128-CTR',
    'company'     => 'PT Adhikari Eka Nusantara',
    'brand'       => 'PositifKreatif.id',
    'student'     => [
        'nama'      => 'Ahmad Atha Fadhilah',
        'nim'       => '2111510422',
        'prodi'     => 'Teknik Informatika',
        'fakultas'  => 'Teknologi Informasi',
        'universitas' => 'Universitas Budi Luhur',
    ],
    'version'     => '1.0.0',
    'base_url'    => '/aes128',
    'upload_path' => __DIR__ . '/../uploads/',
    'encrypt_path'=> __DIR__ . '/../encrypted/',
    'max_upload'  => 100 * 1024 * 1024, // 100 MB
    'allowed_ext' => ['pdf', 'docx', 'xlsx', 'jpg', 'png', 'zip'],
    'allowed_mime' => [
        'application/pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'image/jpeg',
        'image/png',
        'application/zip',
        'application/x-zip-compressed',
    ],
];
