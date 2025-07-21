<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteConfiguration extends Model
{
    protected $fillable = ['form_name', 'email'];

    public static function getEmailForForm($formName, $default = null)
    {
        $config = self::where('form_name', $formName)->first();
        return $config ? $config->email : $default;
    }

    public static function setEmailForForm($formName, $email)
    {
        self::updateOrCreate(
            ['form_name' => $formName],
            ['email' => $email]
        );
    }

    // Получение всех конфигураций
    public static function getAllForms()
    {
        return self::all()->pluck('email', 'form_name');
    }
}
