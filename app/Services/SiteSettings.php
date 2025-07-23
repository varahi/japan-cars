<?php

namespace App\Services;

use App\Models\SiteConfiguration;

class SiteSettings
{
    public static function getWhatsAppLink()
    {
        return SiteConfiguration::getWhatsAppLink(
            env('WHATSAPP_LINK', '#') // Резервное значение из .env
        );
    }

    public static function setWhatsAppLink($link)
    {
        SiteConfiguration::setWhatsAppLink($link);
    }
}
