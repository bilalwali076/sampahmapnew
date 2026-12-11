<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class SupabaseStorage
{
    /**
     * Upload a file to Supabase Storage via REST API and return its public URL.
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        $url = rtrim((string) config('services.supabase.url'), '/');
        $key = (string) config('services.supabase.service_key');
        $bucket = trim((string) config('services.supabase.bucket', 'sampahmap'), '/');

        if ($url === '' || $key === '') {
            throw new RuntimeException('Konfigurasi Supabase Storage (SUPABASE_URL / SUPABASE_SERVICE_ROLE_KEY) belum diatur.');
        }

        $extension = $file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg';
        $path = trim($folder, '/') . '/' . Str::uuid() . '.' . $extension;
        $mimeType = $file->getMimeType() ?: 'application/octet-stream';

        $response = Http::withHeaders([
            'apikey' => $key,
            'Authorization' => 'Bearer ' . $key,
            'x-upsert' => 'false',
        ])->withBody(
            file_get_contents($file->getRealPath()),
            $mimeType
        )->post("{$url}/storage/v1/object/{$bucket}/{$path}");

        if ($response->failed()) {
            throw new RuntimeException('Gagal mengunggah file ke Supabase Storage: ' . $response->status());
        }

        return "{$url}/storage/v1/object/public/{$bucket}/{$path}";
    }

    /**
     * Resolve either a full Supabase URL or a legacy relative storage path.
     */
    public static function url(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return asset('storage/' . ltrim($path, '/'));
    }
}
