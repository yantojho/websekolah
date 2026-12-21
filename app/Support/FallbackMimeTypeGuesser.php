<?php

namespace App\Support;

use Symfony\Component\Mime\MimeTypeGuesserInterface;

/**
 * Penebak MIME cadangan untuk server tanpa ekstensi `fileinfo`.
 *
 * Gambar dikenali dari isi file (getimagesize), dokumen umum dari magic bytes.
 * Dipakai otomatis lewat AppServiceProvider hanya bila fileinfo tidak aktif.
 */
class FallbackMimeTypeGuesser implements MimeTypeGuesserInterface
{
    public function isGuesserSupported(): bool
    {
        return true;
    }

    public function guessMimeType(string $path): ?string
    {
        if (!is_file($path) || !is_readable($path)) {
            return null;
        }

        // Gambar: cukup andal tanpa fileinfo.
        $info = @getimagesize($path);
        if ($info && !empty($info['mime'])) {
            return $info['mime'];
        }

        $handle = @fopen($path, 'rb');
        if (!$handle) {
            return null;
        }
        $head = (string) fread($handle, 16);
        fclose($handle);

        if (str_starts_with($head, '%PDF')) {
            return 'application/pdf';
        }
        if (str_starts_with($head, "PK\x03\x04")) {
            return 'application/zip';
        }
        if (str_starts_with($head, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }
        if (str_starts_with($head, "\x89PNG")) {
            return 'image/png';
        }
        if (str_starts_with($head, 'GIF8')) {
            return 'image/gif';
        }
        if (str_starts_with($head, 'RIFF') && substr($head, 8, 4) === 'WEBP') {
            return 'image/webp';
        }

        // Terakhir, tebak dari ekstensi (untuk file yang memang bernama ekstensi).
        return match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'txt' => 'text/plain',
            'csv' => 'text/csv',
            'json' => 'application/json',
            'xml' => 'application/xml',
            'mp4' => 'video/mp4',
            'mp3' => 'audio/mpeg',
            default => null,
        };
    }
}
