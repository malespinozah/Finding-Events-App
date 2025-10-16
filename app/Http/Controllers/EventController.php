<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\City;
use Illuminate\Http\Request;

class EventController extends Controller
{
    //Show all events per city
    public function index() 
    {
        $events = Event::with('city')->orderBy('event_date')->get();
        return view('events.index', compact('events'));
    }
        // Show the form to create a new event
    public function create()
    {
        // Get all cities to allow the user to assign an event to a city
        $cities = City::all();
        return view('events.create', compact('cities'));
    }

    // Save a new event into the database
    public function store(Request $request)
    {
        // Validate the form inputs before saving
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'event_name' => 'required|string|max:255',
            'event_description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'event_price' => 'nullable|numeric',
            'event_address' => 'nullable|string|max:255',
        ]);
        
        $data = $request->only([
            'city_id',
            'event_name',
            'event_description',
            'event_date',
            'event_time',
            'event_price',
            'event_address'
        ]);
        
        $data['user_id'] = auth()->id();

        // If "Free" is selected, force price to NULL
        if ($request->input('is_free') == 1) {
            $data['event_price'] = null;
        }

        // Create a new event record
        Event::create($data);

        // Redirect back to the dashboard with a success message
        return redirect()->route('dashboard')->with('success', 'Event created successfully!');
    }

    public function edit(Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $cities = \App\Models\City::all();
        return view('events.edit', compact('event', 'cities'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'city_id' => 'required|exists:cities,id',
            'event_name' => 'required|string|max:255',
            'event_description' => 'nullable|string',
            'event_date' => 'required|date',
            'event_time' => 'required',
            'event_price' => 'nullable|numeric',
            'event_address' => 'nullable|string|max:255',
            'is_free' => 'nullable|boolean',
        ]);

        $data = $request->only([
            'city_id',
            'event_name',
            'event_description',
            'event_date',
            'event_time',
            'event_price',
            'event_address'
        ]);

        $data['user_id'] = auth()->id(); 

        // If "Free" is selected, force price to NULL
        if ($request->input('is_free') == 1) {
            $data['event_price'] = null;
        }

        $event->update($data);

        return redirect()->route('dashboard')->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event) {
        if ($event->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        $event->delete();

        return redirect()->route('dashboard')->with('success', 'Event deleted successfully!');
    }

}
