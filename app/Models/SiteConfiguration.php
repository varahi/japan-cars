<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteConfiguration extends Model
{
    protected $fillable = ['form_name', 'emails'];

    public static function getEmailsForForm($formName, $default = null)
    {
        $config = self::where('form_name', $formName)->first();

        if (!$config || empty($config->emails)) {
            $defaultEmails = $default ?? env('MAIL_TO_ADDRESS', config('mail.mail_to_address'));
            return is_array($defaultEmails) ? $defaultEmails : explode(',', $defaultEmails);
        }

        return explode(',', $config->emails);
    }

    public static function setEmailsForForm($formName, $emails)
    {
        if (is_array($emails)) {
            $emails = implode(',', $emails);
        }

        self::updateOrCreate(
            ['form_name' => $formName],
            ['emails' => $emails]
        );
    }

    // Получение всех конфигураций
    public static function getAllForms()
    {
        return self::all()->mapWithKeys(function ($item) {
            return [$item->form_name => $item->emails];
        });
    }
}
