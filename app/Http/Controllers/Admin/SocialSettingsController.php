<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteSettings;
use Illuminate\Http\Request;

class SocialSettingsController extends Controller
{
    public function editWhatsApp()
    {
        $whatsappLink = SiteSettings::getWhatsAppLink();
        return view('admin.settings.whatsapp', compact('whatsappLink'));
    }

    public function updateWhatsApp(Request $request)
    {
        $request->validate([
            'whatsapp_link' => 'required|url'
        ]);

        //        $request->validate([
        //            'whatsapp_link' => [
        //                'required',
        //                'url',
        //                function ($attribute, $value, $fail) {
        //                    if (!str_contains($value, 'wa.me') && !str_contains($value, 'whatsapp.com')) {
        //                        $fail('Пожалуйста, укажите корректную WhatsApp ссылку');
        //                    }
        //                }
        //            ]
        //        ]);

        SiteSettings::setWhatsAppLink($request->whatsapp_link);

        return back()->with('success', 'Ссылка WhatsApp успешно обновлена');
    }
}
