<?php

namespace App\Services;

use Illuminate\Http\Request;

class CarService
{
    public function __construct(
        private readonly YandexCloudService $yandexCloudService,
    ) {
    }

    public function uploadYandexFiles(Request $request)
    {
        $validated = [];

        $filesToUpload = [
            'sbkts', 'epts', 'invoice'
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
            'delete_invoice' => 'invoice',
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

}
