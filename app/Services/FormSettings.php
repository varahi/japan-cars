<?php

namespace App\Services;

use App\Models\SiteConfiguration;

class FormSettings
{
    public static function getEmailsForForm($formName)
    {
        return SiteConfiguration::getEmailsForForm($formName);
    }

    public static function setEmailsForForm($formName, $emails)
    {
        SiteConfiguration::setEmailsForForm($formName, $emails);
    }

    public static function getAllFormEmails()
    {
        return SiteConfiguration::getAllForms();
    }
}
