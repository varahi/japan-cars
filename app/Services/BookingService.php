<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Stage;
use Illuminate\Http\Request;

class BookingService
{
    private const PUBLIC_IMAGE_PATH = 'stages';

    public function __construct(
        private readonly YandexCloudService $yandexCloudService,
        private ImageUploadService $imageUploadService,
    ) {
    }

    public function updateStages(Request $request, Booking $booking)
    {
        // Проверка наличия этапов
        if ($request->has('stage_list_ids')) {

            $stageListIds = $request->input('stage_list_ids');
            $stageDates = $request->input('stage_dates');
            $stageImages = $request->file('stage_images');
            $stageDepartureCitiesIds = $request->input('stage_departure_cities_ids');
            $stageArrivalCitiesIds = $request->input('stage_arrival_cities_ids');
            $stageIntermediateCitiesIds = $request->input('stage_intermediate_cities_ids');

            $existingStageIds = $request->input('existing_stage_ids', []);
            $isNew = $request->input('is_new', []);
            $isDeleted = $request->input('is_deleted', []);

            foreach ($existingStageIds as $key => $id) {
                if (isset($stageListIds[$key])) {
                    // Если стадия помечена для удаления
                    if (isset($isDeleted[$key]) && $isDeleted[$key] == '1') {
                        $stage = Stage::find($id);
                        if ($stage) {
                            if ($stage->image) {
                                $this->imageUploadService->deleteImage($stage->image);
                            }
                            $stage->delete(); // Удалить стадию из базы данных
                        }
                    } else {
                        // Обновление существующей стадии
                        $stage = Stage::find($id);
                        if ($stage) {
                            $stage->update([
                                'stage_list_id' => $stageListIds[$key], // Убрали 'title'
                                'departure_city_id' => isset($stageDepartureCitiesIds[$key]) ? $stageDepartureCitiesIds[$key] : null, // Обновление идентификатора города
                                'arrival_city_id' => isset($stageArrivalCitiesIds[$key]) ? $stageArrivalCitiesIds[$key] : null,
                                'intermediate_city_id' => isset($stageIntermediateCitiesIds[$key]) ? $stageIntermediateCitiesIds[$key] : null,
                                'date' => isset($stageDates[$key]) ? $stageDates[$key] : null,
                            ]);

                            // Обработка изображения
                            if (isset($stageImages[$key]) && $stageImages[$key]) {
                                $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $key);
                                $stage->image = $imagePath;
                                $stage->save(); // Сохранить в базе данных
                            }
                        }
                    }
                }
            }

            // Добавление новых этапов
            for ($key = 0; $key < count($stageListIds); $key++) {
                if (isset($isNew[$key]) && $isNew[$key] == '1') { // Проверка, является ли стадия новой
                    // Создание новой стадии
                    $stage = $booking->stages()->create([
                        'stage_list_id' => $stageListIds[$key], // Убрали 'title'
                        'departure_city_id' => isset($stageDepartureCitiesIds[$key]) ? $stageDepartureCitiesIds[$key] : null, // Привязка идентификатора города
                        'arrival_city_id' => isset($stageArrivalCitiesIds[$key]) ? $stageArrivalCitiesIds[$key] : null,
                        'intermediate_city_id' => isset($stageIntermediateCitiesIds[$key]) ? $stageIntermediateCitiesIds[$key] : null,
                        'date' => isset($stageDates[$key]) ? $stageDates[$key] : null,
                    ]);

                    // Обработка изображения
                    if (isset($stageImages[$key]) && $stageImages[$key]) {
                        $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $key);
                        $stage->image = $imagePath; // Сохраните путь к изображению
                        $stage->save(); // Сохранить в базе данных
                    }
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
