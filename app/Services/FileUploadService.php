<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Store an uploaded file on the public disk and return its public URL path.
     */
    public function upload(UploadedFile $file, string $folder): string
    {
        $path = $file->store("uploads/{$folder}", 'public');

        return '/storage/' . ltrim($path, '/');
    }

    /**
     * Delete a previously stored local public file if it exists.
     */
    public function deleteIfLocal(?string $fileUrl): void
    {
        if (! $fileUrl || ! str_starts_with($fileUrl, '/storage/')) {
            return;
        }

        $relativePath = substr($fileUrl, strlen('/storage/'));
        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}

