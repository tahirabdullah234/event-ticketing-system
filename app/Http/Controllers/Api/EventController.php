<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('event_date', '>', now())->get();
        return EventResource::collection($events);
    }

    public function store(StoreEventRequest $request)
    {
        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'ticket_price' => $request->ticket_price,
            'total_tickets' => $request->total_tickets,
            'available_tickets' => $request->total_tickets,
            'created_by' => $request->user()?->id ?? 1,
        ]);

        return new EventResource($event);
    }
}
