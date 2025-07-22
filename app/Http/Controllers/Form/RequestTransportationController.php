<?php

namespace App\Http\Controllers\Form;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackFormMail;
use App\Models\Feedback;
use App\Services\FormSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class RequestTransportationController extends Controller
{
    public function create()
    {
        return view('partials.forms.request_transportation_modal');
    }

    public function store(Request $request)
    {
        $previousUrl = url()->previous();
        $typeId = config('appeal_types.request_transportation_id');

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'car' => 'required|string',
            'car_type' => 'nullable|string',
            'delivery_direction' => 'nullable|string',
            'price' => 'nullable|string',
            'message' => 'nullable|string',
        ]);

        $feedback = Feedback::create(array_merge(
            $request->only('name', 'phone', 'car', 'car_type', 'delivery_direction', 'price', 'message'),
            ['appeal_type' => $typeId]
        ));

        $mailToAddresses = FormSettings::getEmailsForForm('request_transportation_form');
        foreach ($mailToAddresses as $email) {
            Mail::to($email)->send(new FeedbackFormMail(
                $feedback,
                'Новый запрос на транспортировку авто',
                'emails.request_transportation_form'
            ));
        }
        return redirect($previousUrl)->with('success', __('messages.message_sent'));

    }
}
