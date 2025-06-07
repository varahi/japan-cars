<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait StandardFields
{
    // A method that will be automatically called when the model is created
    public static function bootStandardFields()
    {
        // Handling the "creating" event
        static::creating(function (Model $model) {
            // Default value for fields
            $model->position = $model->position ?? 0;
            $model->is_hidden = $model->is_hidden ?? false;
        });
    }

    // Example of a method to get a position
    public function getPosition()
    {
        return $this->position;
    }

}
