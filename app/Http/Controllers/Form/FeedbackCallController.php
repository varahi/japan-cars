<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackFormMail;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FeedbackCallController extends Controller
{
    public function create()
    {
        return view('partials.forms.backcall_modal');
    }

    public function store(Request $request)
    {
        // Store previous url
        $previousUrl = url()->previous();
        $callbackTypeId = config('appeal_types.feedback_call_id');

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $feedback = Feedback::create(array_merge($request->only('name', 'phone'), ['appeal_type' => $callbackTypeId]));

        if (env('MAIL_TO_ADDRESS') !== null) {
            $mailToAddress = env('MAIL_TO_ADDRESS');
        } else {
            //$mailToAddress = config('mail.mail_to_address');
            $mailToAddress = 'info@t3dev.ru';
        }

        Mail::to($mailToAddress)->send(new FeedbackFormMail(
            $feedback,
            'Новое обращение из формы заказа звонка',
            'emails.feedback_call_form'
        ));

        return redirect($previousUrl)->with('success', __('locallang.message_sent'));
    }
}
