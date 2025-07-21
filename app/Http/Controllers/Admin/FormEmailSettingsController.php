<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FormSettings;
use Illuminate\Http\Request;

class FormEmailSettingsController extends Controller
{
    public function index()
    {
        $forms = [
            'calculate_form' => 'Форма расчета авто',
            'request_form' => 'Форма оставить заявку',
            'request_transportation_form' => 'Форма запроса на транспортировку',
            'feedback_form' => 'Форма обратного звонка',
            'admin_ticket_email' => 'Email для получателя претензий',
        ];

        $emails = FormSettings::getAllFormEmails();

        return view('admin.settings.form_emails', compact('forms', 'emails'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'emails' => 'required|array',
            'emails.*' => 'email'
        ]);

        foreach ($validated['emails'] as $formName => $email) {
            FormSettings::setEmailForForm($formName, $email);
        }

        return back()->with('success', 'Настройки email успешно обновлены');
    }
}
