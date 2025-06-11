<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Stage;
use Illuminate\Http\Request;

class BookingService
{
    public function __construct(
        private readonly YandexCloudService $yandexCloudService,
    ) {
    }

    public function updateStages(Request $request, Booking $booking)
    {

        // Проверка наличия этапов
        if ($request->has('stage_titles') && $request->has('stage_list_ids')) {
            $stageTitles = $request->input('stage_titles');
            $stageListIds = $request->input('stage_list_ids');
            $existingStageIds = $request->input('existing_stage_ids', []);
            $isNew = $request->input('is_new', []); // Новое поле для определения, новые ли стадии
            $isDeleted = $request->input('is_deleted', []);

            // Обновляем существующие этапы
            foreach ($existingStageIds as $key => $id) {
                if (isset($stageTitles[$key]) && isset($stageListIds[$key])) {
                    // Если стадия помечена для удаления
                    if (isset($isDeleted[$key]) && $isDeleted[$key] == '1') {
                        $stage = Stage::find($id);
                        if ($stage) {
                            $stage->delete(); // Удаляем стадию из базы данных
                        }
                    } else {
                        // Обновление существующего этапа
                        $stage = Stage::find($id);
                        if ($stage) {
                            $stage->update([
                                'title' => $stageTitles[$key],
                                'stage_list_id' => $stageListIds[$key],
                            ]);
                        }
                    }
                }
            }

            // Добавляем новые этапы
            for ($key = 0; $key < count($stageTitles); $key++) {
                if (isset($isNew[$key]) && $isNew[$key] == '1') { // Проверяем, новый ли этап
                    $booking->stages()->create([
                        'title' => $stageTitles[$key],
                        'stage_list_id' => $stageListIds[$key],
                    ]);
                }
            }
        }
    }

    public function imageUploader(Request $request)
    {
        $validated = [];

        if ($request->hasFile('documents_scans')) {
            //$validated['documents_scans'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'documents_scans');
            $validated['documents_scans'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'documents_scans');
        }

        if ($request->hasFile('broker_agreement')) {
            //$validated['broker_agreement'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'broker_agreement');
            $validated['broker_agreement'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'broker_agreement');
        }

        if ($request->hasFile('passport')) {
            //$validated['passport'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'passport');
            $validated['passport'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'passport');
        }

        if ($request->hasFile('inn')) {
            //$validated['inn'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'inn');
            $validated['inn'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'inn');
        }

        if ($request->hasFile('invoice_payment')) {
            //$validated['invoice_payment'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'invoice_payment');
            $validated['invoice_payment'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'invoice_payment');
        }

        if ($request->hasFile('payment_receipt')) {
            //$validated['payment_receipt'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'payment_receipt');
            $validated['payment_receipt'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'payment_receipt');
        }

        if ($request->hasFile('signed_agreement')) {
            //$validated['signed_agreement'] = $this->imageUploadService->uploadImage($request, new Car(), self::PUBLIC_IMAGE_PATH, 'signed_agreement');
            $validated['signed_agreement'] = $this->yandexCloudService->uploadYandexCloudFile($request, 'signed_agreement');
        }

        return $validated;
    }
}
