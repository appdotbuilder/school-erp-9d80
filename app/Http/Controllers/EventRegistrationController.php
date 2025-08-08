<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
    /**
     * Store event registration.
     */
    public function store(Request $request)
    {
        $eventId = $request->input('event_id');
        $event = Event::findOrFail($eventId);
        $user = auth()->user();
        
        // Check if event is full
        if ($event->isFull()) {
            return back()->with('error', 'Event is full.');
        }
        
        // Check if user is already registered
        if ($event->registrations()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }
        
        // Create registration
        EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'attendee_name' => $user->name,
            'attendee_email' => $user->email,
            'attendee_phone' => $user->phone,
            'registration_code' => 'REG-' . strtoupper(uniqid()),
            'status' => 'registered',
            'registered_at' => now(),
        ]);
        
        return back()->with('success', 'Successfully registered for the event.');
    }

    /**
     * Cancel event registration.
     */
    public function destroy(Request $request)
    {
        $eventId = $request->input('event_id');
        $event = Event::findOrFail($eventId);
        $user = auth()->user();
        
        $registration = $event->registrations()->where('user_id', $user->id)->first();
        
        if (!$registration) {
            return back()->with('error', 'You are not registered for this event.');
        }
        
        $registration->update(['status' => 'cancelled']);
        
        return back()->with('success', 'Registration cancelled successfully.');
    }
}