<?php

namespace App\Support;

/**
 * Membuat versi WebP ter-cache dari gambar di folder public agar halaman
 * tidak perlu mengunduh gambar berukuran besar (mis. foto 15 MB).
 */
class ImageOptimizer
{
    public const CACHE_DIR = 'images/cache';

    /**
     * URL gambar teroptimasi (WebP) dengan batas lebar/tinggi tertentu.
     * Bila proses gagal, URL gambar asli tetap dipakai sebagai fallback.
     */
    public static function url(string $relativePath, int $maxWidth = 900, int $quality = 78, ?int $maxHeight = null): string
    {
        $relativePath = ltrim(str_replace('\\', '/', trim($relativePath)), '/');

        // Nama file kosong (mis. "images/berita/"): jangan kembalikan alamat beranda,
        // karena browser akan menampilkan ikon gambar rusak. Pakai logo sekolah.
        if ($relativePath === '' || str_ends_with($relativePath, '/')) {
            return asset('images/LOGO_SMK.png');
        }

        if (str_contains($relativePath, '..')) {
            return asset($relativePath);
        }

        $source = public_path($relativePath);
        if (!is_file($source)) {
            return asset($relativePath);
        }

        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        if (in_array($extension, ['svg', 'gif', 'ico'], true) || !function_exists('imagewebp')) {
            return asset($relativePath);
        }

        $sourceSize = @filesize($source) ?: 0;
        if ($sourceSize > 0 && $sourceSize < 15000) {
            return asset($relativePath);
        }

        $info = @getimagesize($source);
        if (!$info || empty($info[0]) || empty($info[1])) {
            return asset($relativePath);
        }

        [$width, $height] = $info;
        $maxWidth = max(1, $maxWidth);
        $maxHeight = $maxHeight !== null ? max(1, $maxHeight) : null;

        $ratio = min(
            1,
            $maxWidth / $width,
            $maxHeight !== null ? $maxHeight / $height : 1
        );

        $targetWidth = max(1, (int) round($width * $ratio));
        $targetHeight = max(1, (int) round($height * $ratio));
        $quality = max(1, min(100, $quality));

        $baseName = pathinfo($source, PATHINFO_FILENAME);
        $baseName = preg_replace('/[^A-Za-z0-9._-]+/', '-', $baseName) ?: 'image';
        $hash = substr(md5($relativePath), 0, 10);
        $cacheName = "{$baseName}-{$hash}-{$targetWidth}x{$targetHeight}-q{$quality}.webp";
        $cacheDir = public_path(self::CACHE_DIR);
        $cachePath = $cacheDir . DIRECTORY_SEPARATOR . $cacheName;

        if (is_file($cachePath) && @filesize($cachePath) > 0) {
            return asset(self::CACHE_DIR . '/' . $cacheName);
        }

        if (!is_dir($cacheDir) && !@mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
            return asset($relativePath);
        }
        if (!is_writable($cacheDir)) {
            return asset($relativePath);
        }

        $data = @file_get_contents($source);
        if ($data === false) {
            return asset($relativePath);
        }

        $image = @imagecreatefromstring($data);
        if (!$image) {
            return asset($relativePath);
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagecopyresampled($canvas, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $width, $height);
        imagedestroy($image);

        $saved = @imagewebp($canvas, $cachePath, $quality);
        imagedestroy($canvas);

        if (!$saved || !is_file($cachePath) || @filesize($cachePath) === 0) {
            @unlink($cachePath);
            return asset($relativePath);
        }

        // Bila hasil WebP justru lebih besar dan ukuran tidak diperkecil, pakai aslinya.
        if ($sourceSize > 0 && @filesize($cachePath) >= $sourceSize && $targetWidth === (int) $width && $targetHeight === (int) $height) {
            @unlink($cachePath);
            return asset($relativePath);
        }

        return asset(self::CACHE_DIR . '/' . $cacheName);
    }
}
