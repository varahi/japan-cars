<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailCheckController extends Controller
{
    public Contact $contact;
    public string $fromEmail; // новое поле для динамического email

    public function __construct(Contact $contact)
    {
        $this->contact = $contact;
        $this->fromEmail = $contact->email ?: env('MAIL_FROM_ADDRESS');
    }

    public function index()
    {
        return view('mail.check');
    }

    public function check(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
        ]);

        try {
            Mail::raw('This is a test email to check mail functionality.', function ($message) use ($data) {
                $message->from($this->fromEmail);
                $message->to($data['email']);
                $message->subject('Test Mail');
            });

            return back()->with('success', 'Email sent successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to send email: ' . $e->getMessage());
        }
    }
}
