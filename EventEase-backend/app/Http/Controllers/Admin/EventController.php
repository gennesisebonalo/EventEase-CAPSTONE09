<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Venue;
use App\Models\EventCategory;
use App\Models\User;
use App\Models\Notification;
use App\Events\NewEventCreated;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::with(['venue', 'category'])->get();
        return view('admin.events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $venues = Venue::all();
        $categories = EventCategory::all();

        return view('admin.events.create', compact('venues', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'venue_id' => 'required|exists:venues,id',
            'category_id' => 'required|exists:event_categories,id',
            'location' => 'required|string|max:255',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
            'invitation_type' => 'required|in:college,basic_ed,all_students',
        ]);

        $event = Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'venue_id' => $request->venue_id,
            'category_id' => $request->category_id,
            'location' => $request->location,
            'status' => $request->status,
            'invitation_type' => $request->invitation_type,
            'organizer_id' => auth()->id(), // ensure auth middleware is enabled
        ]);

        // Send targeted notifications based on invitation_type
        $this->sendTargetedNotifications($event);

        broadcast(new NewEventCreated($event))->toOthers();

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    /**
     * API: return events as JSON for mobile app
     */
    public function apiIndex(Request $request)
    {
        $events = Event::with(['venue', 'category'])
            ->orderBy('start_time', 'asc')
            ->get()
            ->map(function ($e) {
                return [
                    'id' => $e->id,
                    'title' => $e->title,
                    'description' => $e->description,
                    'start_time' => $e->start_time,
                    'end_time' => $e->end_time,
                    'location' => $e->location,
                    'status' => $e->status,
                    'invitation_type' => $e->invitation_type,
                    'venue' => optional($e->venue)->name,
                    'category' => optional($e->category)->name,
                ];
            });

        return response()->json(['data' => $events]);
    }

    /**
     * Send targeted notifications to users based on event invitation_type
     */
    private function sendTargetedNotifications(Event $event)
    {
        $query = User::query();

        // Filter users based on invitation_type
        switch ($event->invitation_type) {
            case 'college':
                $query->where(function($q) {
                    $q->where('user_type', 'college')
                      ->orWhere('department', 'like', '%BSIT%')
                      ->orWhere('department', 'like', '%BSHM%')
                      ->orWhere('department', 'like', '%BSEntrep%')
                      ->orWhere('department', 'like', '%BSEd%')
                      ->orWhere('department', 'like', '%BPEd%');
                });
                break;
            case 'basic_ed':
                $query->where(function($q) {
                    $q->where('user_type', 'basic_ed')
                      ->orWhere('education_level', 'like', '%Elementary%')
                      ->orWhere('education_level', 'like', '%Junior High School%')
                      ->orWhere('education_level', 'like', '%Senior High School%');
                });
                break;
            case 'all_students':
                // Send to all users
                break;
        }

        $targetUsers = $query->get();

        // Create notifications for each target user
        foreach ($targetUsers as $user) {
            Notification::create([
                'user_id' => $user->id,
                'event_id' => $event->id,
                'title' => "New Event: {$event->title}",
                'message' => $event->description,
            ]);
        }
    }
}
