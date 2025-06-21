<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackFormMail;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RequestController extends Controller
{
    public function create()
    {
        return view('partials.forms.request_modal');
    }

    public function store(Request $request)
    {
        // Store previous url
        $previousUrl = url()->previous();
        $typeId = config('appeal_types.request_id');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'city' => 'nullable|string',
            'message' => 'required|string',
        ]);

        $feedback = Feedback::create(array_merge(
            $request->only('name', 'email', 'city', 'message'),
            ['appeal_type' => $typeId]
        ));

        if (env('MAIL_TO_ADDRESS') !== null) {
            $mailToAddress = env('MAIL_TO_ADDRESS');
        } else {
            //$mailToAddress = config('mail.mail_to_address');
            $mailToAddress = 'info@t3dev.ru';
        }

        Mail::to($mailToAddress)->send(new FeedbackFormMail(
            $feedback,
            'Новое обращение на заявку авто',
            'emails.request_form'
        ));

        return redirect($previousUrl)->with('success', __('locallang.message_sent'));
    }
}
