<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public const PUBLIC_IMAGE_FOLDER = 'public';

    public function uploadImage(Request $request, $model, $path, $key)
    {
        // Delete the old image if it exists
        if ($model->image) {
            Storage::disk(self::PUBLIC_IMAGE_FOLDER)->delete($model->image);
        }

        // Load a new image and return the path
        return $request->file($key)->store($path, self::PUBLIC_IMAGE_FOLDER);
    }

    public static function deleteImage($image)
    {
        Storage::disk(self::PUBLIC_IMAGE_FOLDER)->delete($image);
    }
}
