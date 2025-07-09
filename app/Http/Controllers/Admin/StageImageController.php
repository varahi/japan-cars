<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Image;
use App\Models\Stage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StageImageController extends Controller
{
    public function index(Stage $stage)
    {
        return response()->json(
            $stage->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'name' => basename($image->path),
                    'size' => Storage::disk('public')->size($image->path),
                    'url' => asset('storage/' . $image->path)
                ];
            })
        );
    }

    public function store(Request $request, Stage $stage)
    {
        // Логируем входящий запрос для отладки
        //        Log::debug('Dropzone request received', [
        //            'all_files' => $request->allFiles(),
        //            'input_data' => $request->all()
        //        ]);

        try {
            // Валидация (обратите внимание на 'file' вместо 'image' для более точной проверки)
            $request->validate([
                'images' => 'required|file|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            ]);

            // Получаем файл (Dropzone по умолчанию отправляет один файл за раз)
            $file = $request->file('images');

            if (!$file->isValid()) {
                //                Log::error('Uploaded file is not valid', [
                //                    'error' => $file->getError(),
                //                    'client_name' => $file->getClientOriginalName()
                //                ]);
                return response()->json(['error' => 'Invalid file upload'], 400);
            }

            // Сохраняем файл с оригинальным именем
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();
            $filename = $originalName . '_' . time() . '.' . $extension;

            $path = $file->storeAs('stages', $filename, 'public');

            // Проверяем, что файл действительно сохранился
            if (!Storage::disk('public')->exists($path)) {
                throw new \Exception("File was not saved to storage");
            }

            // Создаем запись в БД
            $image = $stage->images()->create([
                'path' => $path,
                'title' => $file->getClientOriginalName(),
                'stage_id' => $stage->id
            ]);

            //            Log::info('File successfully saved', [
            //                'path' => $path,
            //                'image_id' => $image->id,
            //                'storage_path' => storage_path('app/public/' . $path)
            //            ]);

            return response()->json([
                'success' => true,
                'path' => asset('storage/' . $path),
                'image_id' => $image->id
            ]);

        } catch (\Exception $e) {
            //            Log::error('File upload failed', [
            //                'error' => $e->getMessage(),
            //                'trace' => $e->getTraceAsString()
            //            ]);

            return response()->json([
                'error' => 'File upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Stage $stage, Image $image)
    {
        // Проверка принадлежности изображения
        abort_if($image->stage_id !== $stage->id, 403, 'Image does not belong to this stage');

        try {
            // Удаляем файл
            if (Storage::disk('public')->exists($image->path)) {
                Storage::disk('public')->delete($image->path);
            }

            // Удаляем запись из БД
            $image->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => 'Delete failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
