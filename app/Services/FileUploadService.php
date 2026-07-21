<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    public function upload(UploadedFile $file, string $disk = 'public', string $directory = 'uploads', bool $generateUnique = true): string
    {
        $filename = $generateUnique
            ? $this->generateUniqueFilename($file->getClientOriginalName())
            : $file->getClientOriginalName();
        $path = $file->storeAs($directory, $filename, $disk);

        return $path;
    }

    /** @param  array<string, mixed>  $options */
    public function uploadImage(UploadedFile $file, string $disk = 'public', string $directory = 'images', array $options = []): string
    {
        $allowedTypes = $options['allowed_types'] ?? ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, $allowedTypes)) {
            throw new \InvalidArgumentException('Invalid image type. Allowed: '.implode(', ', $allowedTypes));
        }

        $maxSize = $options['max_size'] ?? 5 * 1024 * 1024;

        if ($file->getSize() > $maxSize) {
            throw new \InvalidArgumentException('Image size exceeds maximum allowed size of '.($maxSize / 1024 / 1024).'MB');
        }

        return $this->upload($file, $disk, $directory, $options['generate_unique'] ?? true);
    }

    public function delete(string $path, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->delete($path);
    }

    public function deleteByUrl(string $url, string $disk = 'public'): bool
    {
        $path = parse_url($url, PHP_URL_PATH);

        if ($path) {
            $filename = basename($path);
            $fullPath = ltrim(str_replace($filename, '', $path), '/');

            return $this->delete($fullPath.$filename, $disk);
        }

        return false;
    }

    public function exists(string $path, string $disk = 'public'): bool
    {
        return Storage::disk($disk)->exists($path);
    }

    public function getUrl(string $path, string $disk = 'public'): string
    {
        return Storage::disk($disk)->url($path);
    }

    private function generateUniqueFilename(string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $filename = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $unique = Str::uuid()->toString();

        return "{$filename}-{$unique}.{$extension}";
    }

    public function copy(string $sourcePath, string $destPath, string $disk = 'public'): string
    {
        $content = Storage::disk($disk)->get($sourcePath);
        $destPath = $destPath.'/'.basename($sourcePath);

        Storage::disk($disk)->put($destPath, $content);

        return $destPath;
    }

    public function move(string $sourcePath, string $destPath, string $disk = 'public'): string
    {
        Storage::disk($disk)->move($sourcePath, $destPath.'/'.basename($sourcePath));

        return $destPath.'/'.basename($sourcePath);
    }

    /** @return array<string, mixed> */
    public function getMetadata(string $path, string $disk = 'public'): array
    {
        return [
            'size' => Storage::disk($disk)->size($path),
            'mime_type' => Storage::disk($disk)->mimeType($path),
            'last_modified' => Storage::disk($disk)->lastModified($path),
        ];
    }
}
