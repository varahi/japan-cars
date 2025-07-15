<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\AnswerFormMail;
use App\Models\Answer;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $tickets = Ticket::where('status', $status)->get();
        return view('admin.tickets.index', compact('tickets', 'status'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tickets.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        $response->user_id = auth()->id(); // ID текущего пользователяб т.е. админа
        $response->save();

        if ($request->has('close_ticket')) {
            $ticket->status = 1;
            $response->answer = 'Претензия закрыта администратором ' . Auth::user()->name;
        } elseif ($request->has('open_ticket')) {
            $ticket->status = 0;
            $response->answer = 'Претензия открыта администратором ' . Auth::user()->name;
        }

        $response->save();
        $ticket->save();

        Mail::to($ticket->user->email, $ticket->user->name)->send(new AnswerFormMail($ticket, $response->answer));

        return redirect()->route('admin.tickets.edit', ['ticket' => $ticket, 'status' => $ticket->status])
            ->with('success', __('locallang.answer_added'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        return view('admin.tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Ticket $ticket)
    {
        $status = $request->query('status');
        return view('admin.tickets.edit', compact('ticket', 'status'));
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
    public function destroy(Request $request, Ticket $ticket)
    {
        $status = $request->query('status');
        $ticket->answers()->delete();
        $ticket->delete();

        return redirect()->route('admin.tickets.index', ['status' => $status])->with('success', __('locallang.ticket_deleted'));
    }
}
