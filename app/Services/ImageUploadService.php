<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public const PUBLIC_IMAGE_FOLDER = 'public';

    public function uploadImage(Request $request, $model)
    {
        // Delete the old image if it exists
        if ($model->image) {
            Storage::disk('public')->delete($model->image);
        }

        // Load a new image and return the path
        return $request->file('image')->store('images', self::PUBLIC_IMAGE_FOLDER);
    }
}
