<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    /**
     * Ekstensi yang diizinkan beserta MIME type aslinya.
     * MIME type dicek dari isi file (magic bytes), bukan header HTTP.
     */
    private const ALLOWED = [
        'pdf'  => ['application/pdf'],
        'png'  => ['image/png'],
        'jpg'  => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'webp' => ['image/webp'],
        'ai'   => ['application/postscript', 'application/pdf'],
        'cdr'  => ['application/x-coreldraw', 'application/octet-stream'],
    ];

    /**
     * Magic bytes untuk verifikasi isi file.
     * Kunci = mime type, nilai = hex signature di awal file.
     */
    private const MAGIC_BYTES = [
        'application/pdf'        => '255044462d', // %PDF-
        'image/png'              => '89504e47',   // PNG
        'image/jpeg'             => 'ffd8ff',     // JPEG
        'image/webp'             => '52494646',   // RIFF (WebP)
        'application/postscript' => '2521',       // %!
    ];

    private const MAX_SIZE_BYTES = 20971520; // 20MB
    private const MAX_FILES      = 10;

    // ----------------------------------------------------------------
    // PUBLIC
    // ----------------------------------------------------------------

    /**
     * Validasi dan simpan semua file desain.
     * Melempar InvalidArgumentException jika ada file tidak aman.
     *
     * @param  UploadedFile[]  $files
     * @return array
     */
    public function uploadDesignFiles(array $files, int $orderId): array
    {
        if (count($files) > self::MAX_FILES) {
            throw new \InvalidArgumentException(
                'Maksimal ' . self::MAX_FILES . ' file per pesanan.'
            );
        }

        $saved = [];
        foreach ($files as $index => $file) {
            $saved[] = $this->processFile($file, $orderId, $index);
        }
        return $saved;
    }

    /**
     * Hapus file secara aman — cegah path traversal.
     */
    public function deleteFile(string $filePath): void
    {
        $realPath = realpath(storage_path('app/public/' . $filePath));
        $basePath = realpath(storage_path('app/public/designs'));

        if ($realPath && $basePath && str_starts_with($realPath, $basePath)) {
            Storage::disk('public')->delete($filePath);
        } else {
            Log::warning('FileUploadService: path traversal attempt', [
                'path' => $filePath,
                'ip'   => request()->ip(),
            ]);
        }
    }

    // ----------------------------------------------------------------
    // PRIVATE
    // ----------------------------------------------------------------

    private function processFile(UploadedFile $file, int $orderId, int $index): array
    {
        // 1. Cek file terupload tanpa error
        if (!$file->isValid()) {
            throw new \InvalidArgumentException(
                'File ke-' . ($index + 1) . ' gagal diupload: ' . $file->getErrorMessage()
            );
        }

        // 2. Cek ukuran file
        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException(
                'File "' . $file->getClientOriginalName() . '" melebihi batas 20MB.'
            );
        }

        // 3. Sanitasi nama file asli
        $originalName = $this->sanitizeFilename($file->getClientOriginalName());

        // 4. Cek ekstensi — whitelist only
        $ext = strtolower($file->getClientOriginalExtension());
        if (!array_key_exists($ext, self::ALLOWED)) {
            throw new \InvalidArgumentException(
                'Format "' . $ext . '" tidak diizinkan. ' .
                'Format yang diterima: ' . implode(', ', array_keys(self::ALLOWED))
            );
        }

        // 5. Verifikasi MIME type dari server (bukan dari client/browser)
        $serverMime = $file->getMimeType();
        if (!in_array($serverMime, self::ALLOWED[$ext])) {
            Log::warning('FileUploadService: MIME mismatch', [
                'file'     => $originalName,
                'ext'      => $ext,
                'mime'     => $serverMime,
                'order_id' => $orderId,
                'ip'       => request()->ip(),
            ]);
            throw new \InvalidArgumentException(
                'File "' . $originalName . '" tidak valid. Isi file tidak sesuai dengan formatnya.'
            );
        }

        // 6. Verifikasi magic bytes — cegah file executable tersembunyi
        $this->verifyMagicBytes($file, $originalName, $serverMime);

        // 7. Scan konten berbahaya di PDF/AI
        if (in_array($ext, ['pdf', 'ai'])) {
            $this->scanForMaliciousContent($file, $originalName);
        }

        // 8. Simpan dengan nama acak yang tidak bisa ditebak
        $safeName = sprintf(
            'design_%d_%s_%s.%s',
            $orderId,
            now()->format('YmdHis'),
            Str::random(12),
            $ext
        );
        $folder = 'designs/' . now()->format('Y/m');
        $path   = $file->storeAs($folder, $safeName, 'public');

        Log::info('FileUploadService: file berhasil disimpan', [
            'original' => $originalName,
            'saved_as' => $safeName,
            'size'     => $file->getSize(),
            'order_id' => $orderId,
        ]);

        return [
            'original_name' => $originalName,
            'file_path'     => $path,
            'file_type'     => $serverMime,
            'file_size'     => $file->getSize(),
            'status'        => 'uploaded',
        ];
    }

    /**
     * Bersihkan nama file dari karakter berbahaya.
     * Cegah path traversal dan null byte injection.
     */
    private function sanitizeFilename(string $name): string
    {
        // Hapus null byte
        $name = str_replace(chr(0), '', $name);

        // Ambil nama file saja, hapus path
        $name = basename($name);

        // Ganti karakter berbahaya
        $name = preg_replace('/[\/\\\<>\:"\|\?\*]/', '_', $name);

        // Hapus titik berulang (cegah ../)
        $name = preg_replace('/\.{2,}/', '.', $name);

        // Batasi panjang nama file
        if (strlen($name) > 100) {
            $ext  = pathinfo($name, PATHINFO_EXTENSION);
            $base = substr(pathinfo($name, PATHINFO_FILENAME), 0, 90);
            $name = $base . '.' . $ext;
        }

        return empty(trim($name, '.')) ? 'design_file' : $name;
    }

    /**
     * Verifikasi magic bytes — pastikan isi file sesuai tipe yang diklaim.
     * Cegah file PHP/EXE/script yang disamarkan sebagai gambar/PDF.
     */
    private function verifyMagicBytes(UploadedFile $file, string $name, string $mime): void
    {
        if (!isset(self::MAGIC_BYTES[$mime])) {
            return;
        }

        $handle = fopen($file->getRealPath(), 'rb');
        if (!$handle) {
            return;
        }

        $bytes = fread($handle, 8);
        fclose($handle);

        $hex      = bin2hex($bytes);
        $expected = self::MAGIC_BYTES[$mime];

        if (!str_starts_with($hex, $expected)) {
            Log::warning('FileUploadService: magic bytes mismatch', [
                'file'     => $name,
                'mime'     => $mime,
                'expected' => $expected,
                'got'      => substr($hex, 0, 10),
                'ip'       => request()->ip(),
            ]);
            throw new \InvalidArgumentException(
                'File "' . $name . '" tidak valid atau rusak.'
            );
        }

        // Cegah PHP tag tersembunyi di awal file
        if (preg_match('/<\?php|<\?=/i', substr($bytes, 0, 8))) {
            throw new \InvalidArgumentException(
                'File "' . $name . '" mengandung konten yang tidak diizinkan.'
            );
        }
    }

    /**
     * Scan PDF/AI untuk konten JavaScript atau action berbahaya.
     * PDF bisa menyematkan JS yang berjalan di PDF reader.
     */
    private function scanForMaliciousContent(UploadedFile $file, string $name): void
    {
        $handle = fopen($file->getRealPath(), 'rb');
        if (!$handle) {
            return;
        }

        // Scan 64KB pertama
        $content = fread($handle, 65536);
        fclose($handle);

        $dangerous = [
            '/JavaScript',
            '/JS ',
            '/Launch',
            '/EmbeddedFile',
            '/OpenAction',
            '/AA ',
            'eval(',
            '<script',
        ];

        foreach ($dangerous as $pattern) {
            if (str_contains($content, $pattern)) {
                Log::warning('FileUploadService: konten berbahaya ditemukan', [
                    'file'    => $name,
                    'pattern' => $pattern,
                    'ip'      => request()->ip(),
                ]);
                throw new \InvalidArgumentException(
                    'File "' . $name . '" mengandung konten berbahaya (embedded script).'
                );
            }
        }
    }
}