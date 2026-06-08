<?php

class AES
{
    private const CIPHER = 'AES-128-CTR';
    private const KEY_LENGTH = 16; // 128-bit
    private const IV_LENGTH  = 16;

    public static function generateKey(): string
    {
        return random_bytes(self::KEY_LENGTH);
    }

    public static function generateIV(): string
    {
        return random_bytes(self::IV_LENGTH);
    }

    public static function encrypt(string $data, string $key, string $iv)
    {
        return openssl_encrypt($data, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
    }

    public static function decrypt(string $data, string $key, string $iv)
    {
        return openssl_decrypt($data, self::CIPHER, $key, OPENSSL_RAW_DATA, $iv);
    }

    public static function encryptFile(string $sourcePath, string $destPath): array
    {
        $startTime = microtime(true);

        $key = self::generateKey();
        $iv  = self::generateIV();

        $plaintext = file_get_contents($sourcePath);
        if ($plaintext === false) {
            throw new RuntimeException('Gagal membaca file sumber.');
        }

        $ciphertext = self::encrypt($plaintext, $key, $iv);
        if ($ciphertext === false) {
            throw new RuntimeException('Gagal melakukan enkripsi file.');
        }

        if (file_put_contents($destPath, $ciphertext) === false) {
            throw new RuntimeException('Gagal menyimpan file terenkripsi.');
        }

        $elapsed = microtime(true) - $startTime;

        return [
            'key'             => base64_encode($key),
            'iv'              => base64_encode($iv),
            'original_size'   => strlen($plaintext),
            'encrypted_size'  => strlen($ciphertext),
            'encryption_time' => round($elapsed, 4),
        ];
    }

    public static function decryptFile(string $sourcePath, string $destPath, string $keyB64, string $ivB64): array
    {
        $startTime = microtime(true);

        $key = base64_decode($keyB64);
        $iv  = base64_decode($ivB64);

        if (strlen($key) !== self::KEY_LENGTH || strlen($iv) !== self::IV_LENGTH) {
            throw new RuntimeException('Key atau IV tidak valid.');
        }

        $ciphertext = file_get_contents($sourcePath);
        if ($ciphertext === false) {
            throw new RuntimeException('Gagal membaca file terenkripsi.');
        }

        $plaintext = self::decrypt($ciphertext, $key, $iv);
        if ($plaintext === false) {
            throw new RuntimeException('Gagal melakukan dekripsi. Key mungkin salah.');
        }

        if (file_put_contents($destPath, $plaintext) === false) {
            throw new RuntimeException('Gagal menyimpan file hasil dekripsi.');
        }

        $elapsed = microtime(true) - $startTime;

        return [
            'decrypted_size'  => strlen($plaintext),
            'decryption_time' => round($elapsed, 4),
        ];
    }
}
