<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Stage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingService
{
    private const PUBLIC_IMAGE_PATH = 'stages';

    public function __construct(
        private ImageUploadService $imageUploadService,
    ) {
    }

    public function updateStages(Request $request, Booking $booking)
    {
        // Проверка наличия этапов
        if ($request->has('stage_list_ids')) {

            $stageListIds = $request->input('stage_list_ids');
            $existingStageIds = $request->input('existing_stage_ids', []);
            $isNew = $request->input('is_new', []);
            $isDeleted = $request->input('is_deleted', []);
            $deleteImage = $request->input('delete_images', []);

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

                // If the image is marked for deletion
                if (isset($deleteImage[$id]) && $deleteImage[$id] == '1') {
                    if ($stage->image) {
                        $this->imageUploadService->deleteImage($stage->image); // Удаляем изображение
                    }
                    $stage->image = null;
                }

                // Updating an existing stage
                $stage->update([
                    'stage_list_id' => $stageListIds[$key], // Убрали 'title'
                    'departure_city_id' => $stageDepartureCitiesIds[$id] ?? null, // Update city id by id
                    'arrival_city_id' => $stageArrivalCitiesIds[$id] ?? null,
                    'intermediate_city_id' => $stageIntermediateCitiesIds[$id] ?? null,
                    'date' => isset($stageDates[$key]) ? Carbon::createFromFormat('d.m.Y H:i', $stageDates[$key])->format('Y-m-d H:i:s') : null,
                ]);

                // Image processing
                if (isset($stageImages[$id]) && $stageImages[$id]) {
                    $imagePath = $this->imageUploadService->uploadImage($request, $stage, self::PUBLIC_IMAGE_PATH, 'stage_images.' . $id);
                    $stage->image = $imagePath;
                    $stage->save(); // Save to a database
                }
            }

            // Add new stages
            $index = 0;
            foreach ($stageListIds as $stageKey => $stageListId) {

                if (isset($isNew[$stageKey]) && $isNew[$stageKey] == '1') { // Check if stage a new
                    // Creation a new stage
                    date_default_timezone_set(env('APP_TIMEZONE'));

                    if (isset($_POST['new_stage_dates'][$index])) {
                        //$date = Carbon::createFromFormat('d.m.Y H:i', $_POST['new_stage_dates'][$index])->format('Y-m-d H:i:s');
                        // Используем дату из 'new_stage_dates', если она доступна.
                        // Используем формат Y-m-d, поскольку из файла stage_script.blade.php можем получить только в таком формате
                        $date = Carbon::createFromFormat('Y-m-d', $_POST['new_stage_dates'][$index])->format('Y-m-d H:i:s');
                    } else {
                        $date = Carbon::now()->format('Y-m-d H:i:s'); // Если новой даты нет, установим текущую дату и время
                    }

                    $stage = $booking->stages()->create([
                        'stage_list_id' => $stageListId,
                        'departure_city_id' => $newStageDepartureCitiesIds[$index] ?? null,
                        'arrival_city_id' => $newStageArrivalCitiesIds[$index] ?? null,
                        'intermediate_city_id' => $newStageIntermediateCitiesIds[$index] ?? null,
                        //'date' => isset($newStageImages[$index]) ? $newStageDates[$index] : null,
                        //'date' => isset($stageDates[$index]) ? Carbon::createFromFormat('d.m.Y H:i', $stageDates[$index])->format('Y-m-d H:i:s') : Carbon::now()->format('Y-m-d H:i:s'),
                        'date' => $date,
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
}
