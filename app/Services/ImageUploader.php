<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageUploader
{
    public function upload(UploadedFile $file, string $directory, int $size, ?string $oldPath = null): string
    {
        $path = $directory.'/'.Str::uuid().'.webp';
        $encoded = Image::decode($file)->cover($size, $size)->encodeUsingFileExtension('webp', quality: 85);
        Storage::disk('public')->put($path, (string) $encoded);
        $this->delete($oldPath);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}
