<?php

namespace App\Services;

use App\Models\Car;
use Illuminate\Http\Request;

class CarService
{
    private const PUBLIC_IMAGE_PATH = 'cars';

    public function __construct(
        private readonly YandexCloudService $yandexCloudService,
        private ImageUploadService $imageUploadService,
    ) {
    }

    public function uploadYandexFiles(Request $request)
    {
        $validated = [];

        $filesToUpload = [
            'sbkts', 'epts',
        ];

        foreach ($filesToUpload as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $validated[$fileKey] = $this->yandexCloudService->uploadYandexCloudFile($request, $fileKey);
            }
        }

        return $validated;
    }

    public function deleteYandexFiles(Request $request, $model)
    {

        $filesToDelete = [
            'delete_sbkts' => 'sbkts',
            'delete_epts' => 'epts',
        ];

        foreach ($filesToDelete as $requestKey => $modelKey) {
            if ($request->has($requestKey) && $request->$requestKey == '1') {
                // Check if the file exists in the model
                if ($model->$modelKey) {
                    $this->yandexCloudService->deleteYandexCloudFile($model->$modelKey);
                    $model->$modelKey = null;
                }
            }
        }
    }

    public function updateImages(Request $request, Car $car)
    {
        $request->validate([
            'new_car_images.*' => 'image|mimes:jpeg,png,jpg|max:2048', // Ограничение на изображения
            'image_titles' => 'array',
            'is_new' => 'array',
            'is_deleted' => 'array',
        ]);

        $images = $request->file('new_car_images');
        $titles = $request->input('image_titles', []);
        $isNew = $request->input('is_new', []);
        $isDeleted = $request->input('is_deleted', []);


        //dd($request->all());

        foreach ($images as $index => $image) {
            // Сохраняем изображение


            $path = $image->store('images', 'public');
            //$imagePath = $this->imageUploadService->uploadImage($request, $image, self::PUBLIC_IMAGE_PATH, 'new_car_images.' . $index);
            //dd($path);


            // Создаем запись в модели Image
            $car->images()->create([
                'path' => $path,
                'title' => $titles[$index] ?? null, // Получаем заголовок (если есть)
                'is_new' => (bool)($isNew[$index] ?? false), // Приводим к типу boolean
                'is_deleted' => (bool)($isDeleted[$index] ?? false) // Приводим к типу boolean
            ]);
        }
    }
}
