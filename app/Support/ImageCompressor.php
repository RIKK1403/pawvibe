<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Kompresi foto chat di sisi server (lapis kedua setelah kompresi di browser).
 *
 * - Memperkecil resolusi (sisi terpanjang maks. $maxSide) dan meng-encode ulang sebagai JPEG.
 * - Memperbaiki orientasi EXIF, lalu membuang seluruh metadata (termasuk lokasi GPS).
 * - GIF dibiarkan apa adanya (bisa beranimasi). Jika ekstensi GD tidak tersedia atau proses gagal,
 *   file asli disimpan tanpa diubah.
 */
class ImageCompressor
{
    public function __construct(
        private int $maxSide = 1600,
        private int $quality = 80,
    ) {}

    /** Simpan foto ke $dir (di dalam public/) dan kembalikan path relatif, mis. "uploads/chat/xxxx.jpg". */
    public function store(UploadedFile $file, string $dir = 'uploads/chat'): string
    {
        $name = $this->storeIn($file, public_path($dir));

        return $dir.'/'.$name;
    }

    /**
     * Kompres lalu simpan foto ke direktori absolut. Mengembalikan nama file saja.
     * Dipakai ChatImageStore untuk menulis ke storage privat sebelum dienkripsi.
     */
    public function storeIn(UploadedFile $file, string $target): string
    {
        if (! is_dir($target)) {
            mkdir($target, 0755, true);
        }

        $uuid = Str::uuid()->toString();
        $mime = $file->getMimeType();

        if ($this->canCompress($mime)) {
            $name = $uuid.'.jpg';
            if ($this->compress($file->getRealPath(), $mime, $target.DIRECTORY_SEPARATOR.$name)) {
                return $name;
            }
        }

        $name = $uuid.'.'.($file->guessExtension() ?: 'bin');
        $file->move($target, $name);

        return $name;
    }

    private function canCompress(?string $mime): bool
    {
        if (! extension_loaded('gd')) {
            return false;
        }

        return match ($mime) {
            'image/jpeg' => function_exists('imagecreatefromjpeg'),
            'image/png' => function_exists('imagecreatefrompng'),
            'image/webp' => function_exists('imagecreatefromwebp'),
            default => false, // gif & lainnya: simpan apa adanya
        };
    }

    private function compress(string $source, string $mime, string $dest): bool
    {
        $img = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/webp' => @imagecreatefromwebp($source),
            default => false,
        };
        if (! $img) {
            return false;
        }

        if ($mime === 'image/jpeg') {
            $img = $this->fixOrientation($img, $source);
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $scale = min(1, $this->maxSide / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        // Selalu gambar ulang ke kanvas baru: latar putih untuk PNG/WebP transparan & metadata terbuang
        $out = imagecreatetruecolor($nw, $nh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imageinterlace($out, true); // progressive JPEG

        $ok = imagejpeg($out, $dest, $this->quality);

        // Jika hasil justru lebih besar dari file asli, pakai asli saja
        if ($ok && filesize($dest) >= filesize($source) && $scale === 1.0) {
            @unlink($dest);
            $ok = false;
        }

        return $ok;
    }

    private function fixOrientation(\GdImage $img, string $source): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }
        $exif = @exif_read_data($source);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };

        return $rotated ?: $img;
    }
}
