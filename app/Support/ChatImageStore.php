<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

/**
 * Penyimpanan foto chat terenkripsi.
 *
 * Foto dikompres di ImageCompressor, lalu isi file dienkripsi dengan APP_KEY
 * dan disimpan di disk privat (storage/app/private/chat). Browser tidak pernah
 * mengakses file langsung; ChatController menyajikannya lewat route ber-otentikasi.
 */
class ChatImageStore
{
    public function __construct(private ImageCompressor $compressor = new ImageCompressor) {}

    /** Simpan foto dan kembalikan path relatif di disk privat, mis. "chat/<uuid>.enc". */
    public function store(UploadedFile $file): string
    {
        $tmpDir = storage_path('app/private/chat/tmp');
        $name = $this->compressor->storeIn($file, $tmpDir);
        $tmpPath = $tmpDir.DIRECTORY_SEPARATOR.$name;

        try {
            $bytes = file_get_contents($tmpPath);
            if ($bytes === false) {
                throw new RuntimeException('Foto gagal dibaca setelah dikompres.');
            }
        } finally {
            @unlink($tmpPath);
        }

        $path = 'chat/'.Str::uuid()->toString().'.enc';
        Storage::disk('local')->put($path, Crypt::encryptString($bytes));

        return $path;
    }

    /**
     * Baca dan dekripsi foto. Mendukung path lama di public/uploads/chat
     * agar foto yang diunggah sebelum enkripsi tetap tampil.
     *
     * @return array{bytes: string, mime: string}|null
     */
    public function read(string $path): ?array
    {
        if (str_starts_with($path, 'uploads/')) {
            // Batasi pembacaan ke folder uploads agar path dari DB tidak bisa keluar folder.
            $base = realpath(public_path('uploads'));
            $legacy = realpath(public_path($path));
            if ($base === false || $legacy === false || ! str_starts_with($legacy, $base.DIRECTORY_SEPARATOR)) {
                return null;
            }

            $bytes = file_get_contents($legacy);

            return $bytes === false ? null : ['bytes' => $bytes, 'mime' => $this->mime($bytes)];
        }

        $encrypted = Storage::disk('local')->get($path);
        if ($encrypted === null) {
            return null;
        }

        try {
            $bytes = Crypt::decryptString($encrypted);
        } catch (Throwable) {
            return null;
        }

        return ['bytes' => $bytes, 'mime' => $this->mime($bytes)];
    }

    private function mime(string $bytes): string
    {
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($bytes);

        return is_string($mime) && str_starts_with($mime, 'image/') ? $mime : 'application/octet-stream';
    }
}
