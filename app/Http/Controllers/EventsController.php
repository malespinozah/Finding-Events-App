<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;


class EventsController extends Controller
{
    public function index()
    {
        $events = Event::with(['city','user'])
            ->orderByRaw('MONTH(event_date), DAY(event_date)')
            ->get();

        return view('events.index', compact('events'));
    }
}
