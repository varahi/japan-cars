<?php

namespace App\Services;

use Illuminate\Database\Seeder;

class SiteConfigurationSeeder extends Seeder
{
    public function run()
    {
        $defaultEmail = env('MAIL_TO_ADDRESS', config('mail.mail_to_address'));

        FormSettings::setEmailForForm('calculate_form', $defaultEmail);
        FormSettings::setEmailForForm('request_form', $defaultEmail);
        FormSettings::setEmailForForm('request_transportation_form', $defaultEmail);
        FormSettings::setEmailForForm('feedback_form', $defaultEmail);
        FormSettings::setEmailForForm('admin_ticket_email', $defaultEmail);
    }
}
