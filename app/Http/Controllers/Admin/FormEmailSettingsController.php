<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FormSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
            'emails.*' => 'required|string' // Валидация каждого поля как строки
        ]);

        foreach ($validated['emails'] as $formName => $emailsString) {
            // Разбиваем строку на массив email, очищаем от пробелов
            $emailsArray = array_map('trim', explode(',', $emailsString));

            // Дополнительная валидация каждого email
            $validator = Validator::make(['emails' => $emailsArray], [
                'emails.*' => 'email'
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            FormSettings::setEmailsForForm($formName, $emailsArray);
        }

        return back()->with('success', 'Настройки email успешно обновлены');
    }
}
