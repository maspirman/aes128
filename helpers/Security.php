<?php

class Security
{
    public static function escape(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    public static function getClientIp(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }

    public static function validateExtension(string $filename, array $allowed): bool
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, $allowed, true);
    }

    public static function validateMime(string $filepath, array $allowedMimes): bool
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $filepath);
        finfo_close($finfo);
        return in_array($mime, $allowedMimes, true);
    }

    public static function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        }
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public static function generateUniqueFilename(string $originalName): string
    {
        $ext = pathinfo($originalName, PATHINFO_EXTENSION);
        return uniqid('file_', true) . '.' . strtolower($ext);
    }

    /**
     * Hitung throughput: bytes / detik → KB/s atau MB/s
     */
    public static function calcThroughput(int $bytes, float $seconds): array
    {
        if ($seconds <= 0 || $bytes <= 0) {
            return ['value' => 0, 'unit' => 'KB/s', 'raw' => 0];
        }

        $kbPerSec = ($bytes / 1024) / $seconds;

        if ($kbPerSec >= 1024) {
            return [
                'value' => round($kbPerSec / 1024, 2),
                'unit'  => 'MB/s',
                'raw'   => $kbPerSec / 1024,
            ];
        }

        return [
            'value' => round($kbPerSec, 2),
            'unit'  => 'KB/s',
            'raw'   => $kbPerSec,
        ];
    }

    public static function formatThroughput(int $bytes, float $seconds): string
    {
        $t = self::calcThroughput($bytes, $seconds);
        return $t['value'] . ' ' . $t['unit'];
    }
}
