<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Mail\AnswerFormMail;
use App\Mail\AnswerToAdminFormMail;
use App\Mail\TicketFormMail;
use App\Models\Answer;
use App\Models\Ticket;
use App\Services\FormSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $tickets = Ticket::with('user')
            ->where('user_id', $user->id)
            ->where('status', 0)
            ->get();

        return view('site.tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('site.tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|integer',
        ]);

        $user = Auth::user();
        $ticket = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            'user_id' => auth()->id(), // If of user
            'priority' => $request->priority,
            'status' => 0
        ]);

        // Send email to admin
        $mailToAddresses = FormSettings::getEmailsForForm('admin_ticket_email');
        foreach ($mailToAddresses as $email) {
            Mail::to($email)->send(new TicketFormMail($ticket, $user));
        }
        return redirect()->route('user.tickets.index')->with('success', __('messages.ticket_created'));
    }

    public function storeResponse(Request $request, Ticket $ticket)
    {
        $request->validate([
            'answer' => 'nullable|string|max:1000',
        ]);

        // Создайте новый ответ для тикета
        $response = new Answer();
        $response->answer = $request->input('answer');
        $response->ticket_id = $ticket->id;
        $response->user_id = auth()->id(); // ID текущего пользователяб т.е. front-end user
        $response->save();

        $response->save();
        $ticket->save();

        if (env('MAIL_TO_ADDRESS') !== null) {
            $mailToAddress = env('MAIL_TO_ADDRESS');
        } else {
            $mailToAddress = config('mail.mail_to_address');
        }

        Mail::to($mailToAddress)->send(new AnswerToAdminFormMail($ticket, $response->answer));

        return redirect()->route('user.tickets.index')->with('success', __('messages.your_answer_added'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ticket $ticket)
    {
        $this->authorize('edit', $ticket);
        return view('site.tickets.edit', compact('ticket'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
