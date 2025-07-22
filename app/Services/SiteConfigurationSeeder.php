<?php

namespace App\Services;

use Illuminate\Database\Seeder;

class SiteConfigurationSeeder extends Seeder
{
    public function run()
    {
        $defaultEmail = env('MAIL_TO_ADDRESS', config('mail.mail_to_address'));

        FormSettings::setEmailsForForm('calculate_form', $defaultEmail);
        FormSettings::setEmailsForForm('request_form', $defaultEmail);
        FormSettings::setEmailsForForm('request_transportation_form', $defaultEmail);
        FormSettings::setEmailsForForm('feedback_form', $defaultEmail);
        FormSettings::setEmailsForForm('admin_ticket_email', $defaultEmail);
        SiteSettings::setWhatsAppLink(env('WHATSAPP_LINK', '#'));
    }
}
