<?php

namespace App\Services;

class FormSettings
{
    public static function getEmailsForForm($formName)
    {
        return \App\Models\SiteConfiguration::getEmailsForForm($formName);
    }

    public static function setEmailsForForm($formName, $emails)
    {
        \App\Models\SiteConfiguration::setEmailsForForm($formName, $emails);
    }

    public static function getAllFormEmails()
    {
        return \App\Models\SiteConfiguration::getAllForms();
    }
}
