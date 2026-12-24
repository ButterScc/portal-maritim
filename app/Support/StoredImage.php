<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class StoredImage
{
    public static function store(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, config('filesystems.default'));
    }

    public static function isLegacyPath(?string $path): bool
    {
        if (! is_string($path) || $path === '') {
            return false;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return true;
        }

        return str_starts_with($path, 'images/');
    }

    public static function url(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        if (str_starts_with($normalized, 'images/') || is_file(public_path($normalized))) {
            return asset($normalized);
        }

        $disk = config('filesystems.default');

        return Storage::disk($disk)->url($normalized);
    }

    public static function delete(?string $path): void
    {
        if (! is_string($path) || trim($path) === '' || self::isLegacyPath($path)) {
            return;
        }

        $disk = config('filesystems.default');
        $storage = Storage::disk($disk);
        $normalized = ltrim($path, '/');

        if ($storage->exists($normalized)) {
            $storage->delete($normalized);
        }
    }
}
