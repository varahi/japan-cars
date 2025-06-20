<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackCallFormMail;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class FeedbackCallController extends Controller
{
    //    public function create()
    //    {
    //        return view('site.feedback.feedback_call_create');
    //    }

    public function store(Request $request)
    {
        // Store previous url
        $previousUrl = url()->previous();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:255',
        ]);

        $feedback = Feedback::create(array_merge($request->only('name', 'phone'), ['appeal_type' => self::APPEAL_TYPE_FEEDBACK_CALL]));

        Mail::to(env('MAIL_TO_ADDRESS'))->send(new FeedbackCallFormMail($feedback));

        return redirect($previousUrl)->with('success', __('locallang.message_sent'));
    }
}
