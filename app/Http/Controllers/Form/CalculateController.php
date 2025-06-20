<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Mail\ContactFormMail;
use App\Mail\FeedbackFormMail;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CalculateController extends Controller
{
    public function create()
    {
        return view('partials.forms.calculate_modal');
    }

    public function store(Request $request)
    {
        $previousUrl = url()->previous();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'city' => 'nullable|string',
            'brand' => 'nullable|string',
            'year' => 'nullable|string',
            'phone' => 'nullable|string',
        ]);

        $feedback = Feedback::create($request->only(
            'name',
            'email',
            'city',
            'brand',
            'year',
            'phone',
            ['appeal_type' => self::APPEAL_TYPE_CALCULATE]
        ));

        Mail::to(env('MAIL_TO_ADDRESS'))->send(new FeedbackFormMail(
            $feedback,
            'Новое обращение на расчет стоимости авто',
            'emails.calculate_form'
        ));

        return redirect($previousUrl)->with('success', __('locallang.message_sent'));
    }

}
