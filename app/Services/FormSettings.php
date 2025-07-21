<?php

namespace App\Services;

class FormSettings
{
    public static function getEmailForForm($formName)
    {
        return \App\Models\SiteConfiguration::getEmailForForm(
            $formName,
            env('MAIL_TO_ADDRESS', config('mail.mail_to_address'))
        );
    }

    public static function setEmailForForm($formName, $email)
    {
        \App\Models\SiteConfiguration::setEmailForForm($formName, $email);
    }

    public static function getAllFormEmails()
    {
        return \App\Models\SiteConfiguration::getAllForms();
    }
}
