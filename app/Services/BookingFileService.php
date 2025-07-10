<?php

namespace App\Services;

use Illuminate\Http\Request;

class BookingFileService
{
    public function __construct(
        private readonly YandexCloudService $yandexCloudService,
    ) {
    }

    public function uploadFiles(Request $request)
    {
        $validated = [];

        $filesToUpload = [
            'documents_scans',
            'broker_agreement',
            'delivery_contract',
            'passport',
            'inn',
            'snils',
            'invoice_payment',
            'invoice_receipt',
            'payment_receipt',
            'signed_agreement',
            'bank_agreement',
            'statement',
            'passport_1',
            'passport_2',
            'passport_3',
            'passport_4',
            'additional_1',
            'additional_2',
            'additional_3',
        ];

        foreach ($filesToUpload as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $validated[$fileKey] = $this->yandexCloudService->uploadYandexCloudFile($request, $fileKey);
            }
        }

        return $validated;
    }

    public function deleteFiles(Request $request, $model)
    {

        $filesToDelete = [
            'delete_documents_scans' => 'documents_scans',
            'delete_broker_agreement' => 'broker_agreement',
            'delete_passport' => 'passport',
            'delete_inn' => 'inn',
            'delete_snils' => 'snils',
            'delete_invoice_payment' => 'invoice_payment',
            'delete_payment_receipt' => 'payment_receipt',
            'delete_signed_agreement' => 'signed_agreement',
            'delete_bank_agreement' => 'bank_agreement',
            'delete_invoice_receipt' => 'invoice_receipt',
            'delete_statement' => 'statement',
            'delete_passport_1' => 'passport_1',
            'delete_passport_2' => 'passport_2',
            'delete_passport_3' => 'passport_3',
            'delete_passport_4' => 'passport_4',
            'delete_delivery_contract' => 'delivery_contract',
            'delete_additional_1' => 'additional_1',
            'delete_additional_2' => 'additional_2',
            'delete_additional_3' => 'additional_3',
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
