<?php

namespace App\Services;

class ValidationService
{
    public function transformHiddenField(array $validated): array
    {
        if (isset($validated['is_hidden'])) {
            $validated['is_hidden'] = $validated['is_hidden'] === 'yes' ? 1 : ($validated['is_hidden'] === 'no' ? 0 : null);
        }
        return $validated;
    }
}
