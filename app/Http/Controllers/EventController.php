<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
 public function index()
{
    $events = Event::latest()->get();

    return view('calendar.index', compact('events'));
}

    public function store(Request $request)
    {
        Event::create([

            'title' => $request->title,
            'date' => $request->date,
            'color' => $request->color,

        ]);

        return redirect()->back();
    }
        public function destroy(Event $event)
{
    $event->delete();

    return redirect()->back();
}
}
