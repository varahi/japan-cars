<?php

namespace App\Http\Controllers\Form;

use App\Mail\FeedbackFormMail;
use App\Models\Feedback;
use App\Services\FormSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SimpleCalculateController
{
    //    public function store(Request $request)
    //    {
    //        $previousUrl = url()->previous();
    //        $calculateTypeId = config('appeal_types.calculate_id');
    //
    //        $request->validate([
    //            'name' => 'required|string|max:255',
    //            'phone' => 'required|string',
    //            'message' => 'nullable|string',
    //        ]);
    //
    //        $feedback = Feedback::create(array_merge(
    //            $request->only('name', 'phone', 'message'),
    //            ['appeal_type' => $calculateTypeId]
    //        ));
    //
    //        $mailToAddresses = FormSettings::getEmailsForForm('calculate_form');
    //        foreach ($mailToAddresses as $email) {
    //            Mail::to($email)->send(new FeedbackFormMail(
    //                $feedback,
    //                'Новое обращение на расчет стоимости авто',
    //                'emails.simple_calculate_form'
    //            ));
    //        }
    //        return redirect($previousUrl)->with('success', __('messages.message_sent'));
    //    }

    public function store(Request $request)
    {
        $previousUrl = url()->previous();
        $calculateTypeId = config('appeal_types.calculate_id');

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string',
            'message' => 'nullable|string',
        ]);

        $feedback = Feedback::create(array_merge(
            $request->only('name', 'phone', 'message'),
            ['appeal_type' => $calculateTypeId]
        ));

        $mailToAddresses = FormSettings::getEmailsForForm('calculate_form');
        foreach ($mailToAddresses as $email) {
            Mail::to($email)->send(new FeedbackFormMail(
                $feedback,
                'Новое обращение на расчет стоимости авто',
                'emails.simple_calculate_form'
            ));
        }

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect($previousUrl)->with('success', __('messages.message_sent'));
    }
}
