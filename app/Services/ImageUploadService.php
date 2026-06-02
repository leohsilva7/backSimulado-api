<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

final readonly class ImageUploadService
{
    public function upload(?UploadedFile $image): ?string
    {
        $imagePath = null;
        if ($image) {
            $imageExtension = $image->getClientOriginalExtension();
            $imageName = Str::uuid().'.'.$imageExtension;
            $imagePath = $image->storeAs('uploads', $imageName, 'public');
        }

        return $imagePath;
    }
}
