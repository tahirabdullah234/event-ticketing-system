<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return Event::where('event_date', '>', now())->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'event_date' => 'required|date',
            'ticket_price' => 'required|numeric|min:0',
            'total_tickets' => 'required|integer|min:1',
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'ticket_price' => $request->ticket_price,
            'total_tickets' => $request->total_tickets,
            'available_tickets' => $request->total_tickets,
            'created_by' => $request->user()?->id ?? 1,
        ]);

        return response()->json($event, 201);
}
}
