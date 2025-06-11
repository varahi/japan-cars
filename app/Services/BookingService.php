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
        // Checking for the presence of stages
        if ($request->has('stage_titles') && $request->has('stage_list_ids')) {
            $stageTitles = $request->input('stage_titles');
            $stageImages = $request->file('stage_images');

            $stageListIds = $request->input('stage_list_ids');
            $existingStageIds = $request->input('existing_stage_ids', []);
            $isNew = $request->input('is_new', []); // New field to determine if stages are new
            $isDeleted = $request->input('is_deleted', []);

            foreach ($existingStageIds as $key => $id) {
                if (isset($stageTitles[$key]) && isset($stageListIds[$key])) {

                    // If the stage is marked for deletion
                    if (isset($isDeleted[$key]) && $isDeleted[$key] == '1') {
                        $stage = Stage::find($id);
                        if ($stage) {
                            if ($stage->image) {
                                $this->imageUploadService->deleteImage($stage->image);
                            }
                            $stage->delete(); // Delete stage from database
                        }
                    } else {
                        // Updating an existing stage
                        $stage = Stage::find($id);
                        if ($stage) {
                            $stage->update([
                                'title' => $stageTitles[$key],
                                'stage_list_id' => $stageListIds[$key],
                            ]);

                            // Image processing
                            if (isset($stageImages[$key]) && $stageImages[$key]) {
                                $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $key);
                                $stage->image = $imagePath;
                                $stage->save();
                            }
                        }
                    }
                }
            }

            // Add new stages
            for ($key = 0; $key < count($stageTitles); $key++) {
                if (isset($isNew[$key]) && $isNew[$key] == '1') { // Checking if a stage is new
                    // Creating a new stage
                    $stage = $booking->stages()->create([
                        'title' => $stageTitles[$key],
                        'stage_list_id' => $stageListIds[$key],
                    ]);

                    // Image processing
                    if (isset($stageImages[$key]) && $stageImages[$key]) {
                        $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $key);
                        $stage->image = $imagePath; // Здесь вы сохраните путь к изображению
                        $stage->save(); // Save to database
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
