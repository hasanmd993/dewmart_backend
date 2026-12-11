<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageUploadService
{
    /**
     * Store an uploaded image, resizing and converting to WebP when supported.
     */
    public static function storeOptimized(UploadedFile $file, string $directory, int $maxWidth = 1600, int $quality = 82): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        if (in_array($ext, ['svg', 'ico'], true)) {
            return '/storage/'.$file->store($directory, 'public');
        }

        try {
            $image = Image::read($file->getRealPath());
            if ($image->width() > $maxWidth) {
                $image->scale(width: $maxWidth);
            }

            $filename = $directory.'/'.Str::uuid().'.webp';
            Storage::disk('public')->put($filename, (string) $image->toWebp($quality));

            return '/storage/'.$filename;
        } catch (\Throwable) {
            return '/storage/'.$file->store($directory, 'public');
        }
    }
}
