<?php

namespace App\Services;

use App\Models\BlogMedia;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogMediaService
{
    public function store(UploadedFile $file, string $alt): BlogMedia
    {
        $size = @getimagesize($file->getRealPath());
        if (! $size || $size[0] * $size[1] > 24000000) {
            throw ValidationException::withMessages(['image' => 'Use an image with fewer than 24 million pixels.']);
        }
        $image = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if (! $image) {
            throw ValidationException::withMessages(['image' => 'This image could not be decoded.']);
        }
        $width = min(1600, imagesx($image));
        $height = (int) round(imagesy($image) * $width / imagesx($image));
        $resized = imagescale($image, $width, $height);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        ob_start();
        imagewebp($resized, null, 82);
        $bytes = ob_get_clean();
        imagedestroy($image);
        imagedestroy($resized);
        $path = 'blog/'.Str::uuid().'.webp';
        if (! Storage::disk('public')->put($path, $bytes)) {
            throw new \RuntimeException('Image storage failed.');
        }
        foreach ([480, 960] as $variantWidth) {
            if ($variantWidth >= $width) {
                continue;
            }
            $base = imagecreatefromstring($bytes);
            $variant = imagescale($base, $variantWidth, (int) round($height * $variantWidth / $width));
            imagealphablending($variant, false);
            imagesavealpha($variant, true);
            ob_start();
            imagewebp($variant, null, 82);
            $variantBytes = ob_get_clean();
            imagedestroy($base);
            imagedestroy($variant);
            if (! Storage::disk('public')->put(str_replace('.webp', '-'.$variantWidth.'.webp', $path), $variantBytes)) {
                throw new \RuntimeException('Image variant storage failed.');
            }
        }

        return BlogMedia::create(['path' => $path, 'alt' => $alt, 'width' => $width, 'height' => $height]);
    }
}
