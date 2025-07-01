<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class YandexCloudService
{
    public function uploadYandexCloudFile(Request $request, $key)
    {
        $request->validate([
            //$key => 'required|image|max:10240', // Max 10Mb
            $key => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,zip,rar|max:20480',
        ]);

        // Get fiel
        $file = $request->file($key);

        // Uploading a file to Yandex Object Storage
        $path = Storage::disk('yandex')->putFile('uploads', $file);

        // Get the URL of the downloaded file
        $url = Storage::disk('yandex')->url($path);

        // Get file url
        return $url;
    }

    public function deleteYandexCloudFile($path)
    {
        return Storage::disk('yandex')->delete($path);
    }
}
