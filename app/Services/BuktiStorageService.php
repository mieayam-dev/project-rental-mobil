<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class BuktiStorageService
{
    private const BLOB_BASE_URL = 'https://blob.vercel-storage.com';

    private const BLOB_API_VERSION = '7';

    public function store(UploadedFile $file): string
    {
        $token = $this->blobToken();
        if ($token === '') {
            return (string) $file->store('bukti-pembayaran', 'uploads');
        }

        $extension = strtolower($file->extension() ?: $file->getClientOriginalExtension() ?: 'jpg');
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';
        $pathname = 'bukti-pembayaran/' . Str::uuid()->toString() . '.' . $extension;
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Gagal membaca file bukti pembayaran yang diunggah.');
        }

        $response = Http::timeout(20)
            ->withToken($token)
            ->withHeaders([
                'x-api-version' => self::BLOB_API_VERSION,
                'x-add-random-suffix' => '1',
                'x-content-type' => $mimeType,
                'content-type' => $mimeType,
            ])
            ->withBody($contents, $mimeType)
            ->put(self::BLOB_BASE_URL . '/' . $pathname);

        $url = $response->json('url');
        if (! $response->successful() || ! is_string($url) || $url === '') {
            throw new RuntimeException('Gagal mengunggah bukti pembayaran ke penyimpanan cloud. Silakan coba lagi.');
        }

        return $url;
    }

    public function delete(?string $pathOrUrl): void
    {
        $target = trim((string) $pathOrUrl);
        if ($target === '') {
            return;
        }

        if (str_starts_with($target, 'http://') || str_starts_with($target, 'https://')) {
            $token = $this->blobToken();
            if ($token === '') {
                return;
            }

            try {
                Http::timeout(10)
                    ->withToken($token)
                    ->withHeaders([
                        'x-api-version' => self::BLOB_API_VERSION,
                    ])
                    ->post(self::BLOB_BASE_URL . '/delete', [
                        'urls' => [$target],
                    ]);
            } catch (Throwable) {
                // Best-effort cleanup so database operations are not blocked
            }

            return;
        }

        Storage::disk('uploads')->delete($target);
    }

    private function blobToken(): string
    {
        return trim((string) config('services.vercel_blob.token', ''));
    }
}
