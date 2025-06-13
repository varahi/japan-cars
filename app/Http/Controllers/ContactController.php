<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function create()
    {
        return view('site.contact.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($request->only('name', 'email', 'message'));

        Mail::to(env('MAIL_TO_ADDRESS'))->send(new ContactFormMail($contact));

        return redirect()->route('contact.create')->with('success', __('locallang.message_sent'));
    }
}
