<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait StandardFields
{
    // Метод, который будет автоматически вызываться при создании модели
    public static function bootStandardFields()
    {
        // Обработка события "creating"
        static::creating(function (Model $model) {
            // Установите значения по умолчанию для полей
            $model->position = $model->position ?? 0; // Укажите значение по умолчанию, если не задано
            $model->is_active = $model->is_active ?? true; // Укажите значение по умолчанию, если не задано
            $model->is_hidden = $model->is_hidden ?? true; // Укажите значение по умолчанию, если не задано
        });
    }

    // Пример метода для получения позиции
    public function getPosition()
    {
        return $this->position;
    }

}
