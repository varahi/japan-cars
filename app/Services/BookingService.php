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

            // input arrays for exiting stage
            $stageDepartureCitiesIds = $request->input('stage_departure_cities_ids');
            $stageArrivalCitiesIds = $request->input('stage_arrival_cities_ids');
            $stageIntermediateCitiesIds = $request->input('stage_intermediate_cities_ids');
            $stageDates = $request->input('stage_dates');
            $stageImages = $request->file('stage_images');

            // input arrays for new stage
            $newStageDepartureCitiesIds = $request->input('new_stage_departure_cities_ids');
            $newStageArrivalCitiesIds = $request->input('new_stage_arrival_cities_ids');
            $newStageIntermediateCitiesIds = $request->input('new_stage_intermediate_cities_ids');
            $newStageDates = $request->input('new_stage_dates');
            $newStageImages = $request->file('new_stage_images');


            $existingStageIds = $request->input('existing_stage_ids', []);
            $isNew = $request->input('is_new', []);
            $isDeleted = $request->input('is_deleted', []);

            foreach ($existingStageIds as $key => $id) {
                $stage = Stage::find($id);
                if (!$stage) {
                    continue; // Skip if stage not found
                }

                // If the stage is marked for deletion
                if (isset($isDeleted[$key]) && $isDeleted[$key] == '1') {
                    if ($stage->image) {
                        $this->imageUploadService->deleteImage($stage->image);
                    }
                    $stage->delete();
                    continue; // Next identifier
                }

                // Updating an existing stage
                $stage->update([
                    'stage_list_id' => $stageListIds[$key], // Убрали 'title'
                    'departure_city_id' => $stageDepartureCitiesIds[$id] ?? null, // Update city id by id
                    'arrival_city_id' => $stageArrivalCitiesIds[$id] ?? null,
                    'intermediate_city_id' => $stageIntermediateCitiesIds[$id] ?? null,
                    'date' => isset($stageDates[$key]) ? $stageDates[$key] : null,
                ]);

                // Image processing
                if (isset($stageImages[$key]) && $stageImages[$key]) {
                    $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $id);
                    $stage->image = $imagePath;
                    $stage->save(); // Save to database
                }
            }

            // Add new stages
            $index = 0;
            foreach ($stageListIds as $stageKey => $stageListId) {

                if (isset($isNew[$stageKey]) && $isNew[$stageKey] == '1') { // Check if stage a new
                    // Creation a new stage
                    $stage = $booking->stages()->create([
                        'stage_list_id' => $stageListId,
                        'departure_city_id' => $newStageDepartureCitiesIds[$index] ?? null,
                        'arrival_city_id' => $newStageArrivalCitiesIds[$index] ?? null,
                        'intermediate_city_id' => $newStageIntermediateCitiesIds[$index] ?? null,
                        'date' => isset($newStageImages[$index]) ? $newStageDates[$index] : null,

                    ]);

                    // Image processing
                    if (isset($newStageImages[$index]) && $newStageImages[$index]) {
                        $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'new_stage_images.' . $index);
                        $stage->image = $imagePath;
                        $stage->save();
                    }

                    $index++;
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
