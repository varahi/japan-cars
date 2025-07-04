<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Image;
use Illuminate\Http\Request;

class AttachImageService
{
    private const PUBLIC_IMAGE_PATH = 'cars';

    public function __construct(
        private ImageUploadService $imageUploadService,
    ) {
    }

    public function updateImages(Request $request, Car $car)
    {

        $existingImageIds = $request->input('existing_images_ids', []);
        $isNew = $request->input('is_new', []);
        $isDeleted = $request->input('is_deleted', []);

        // input arrays for exiting stage
        $imageTitles = $request->input('image_titles', []);
        $imagePaths = $request->file('image_paths');

        // input arrays for new stage
        $newImageTitles = $request->input('new_image_titles');
        $newImagePaths = $request->file('new_image_paths');

        // Add new images
        if($newImagePaths) {
            foreach ($newImagePaths as $index => $image) {

                $path = $image->store(self::PUBLIC_IMAGE_PATH, 'public');
                $car->images()->create([
                    'path' => $path,
                    'title' => isset($newImageTitles[$index]) ? $newImageTitles[$index] : null,
                ]);
            }
        }

        if(count($existingImageIds) > 0) {
            foreach ($existingImageIds as $key => $id) {
                $image = Image::find($id);
                if (!$image) {
                    continue; // Skip if stage not found
                }

                // If the image is marked for deletion
                if (isset($isDeleted[$key]) && $isDeleted[$key] == '1') {
                    if ($image->path) {
                        $this->imageUploadService->deleteImage($image->path);
                    }
                    $image->delete();
                    continue; // Next identifier
                }

                // Updating an existing image
                $image->update([
                    'title' => isset($imageTitles[$key]) ? $imageTitles[$key] : null,
                ]);

                // Image processing
                if (isset($imagePaths[$id]) && $imagePaths[$id]) {
                    $imagePath = $this->imageUploadService->uploadImage($request, $image, self::PUBLIC_IMAGE_PATH, 'image_paths.' . $id);
                    $image->path = $imagePath;
                    $image->save(); // Save to a database
                }
            }
        }
    }
}
