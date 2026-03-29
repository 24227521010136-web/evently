<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventsController extends Controller
{
    public function getAllEvents()
    {
        // Logic to retrieve and return all events
        $Events = Event::with('category')
            ->where('visibility', 'public')
            ->where('status', 'approved')
            ->orderBy('start_datetime', 'desc')
            ->get();
        return response()->json([
            'success' => true,
            'data' => $Events,
            'message' => 'Events retrieved successfully'
        ]);
    }
    public function show($slug)
    {
        $Event = Event::with('category')
            ->where('slug', $slug)
            ->where('visibility', 'public')
             ->where('status', 'approved')
            ->firstOrFail();
        return response()->json([
            'success' => true,
            'data' => $Event
        ]);
    }
    public function latest()
    {
        $latestEvents = Event::with('category')
            ->where('visibility', 'public')
             ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        return response()->json([
            'success' => true,
            'data' => $latestEvents
        ]);
    }
    public function featured()
    {
        $featuredEvents = Event::with('category')
        ->where('visibility', 'public')
         ->where('status', 'approved')
        ->where('is_featured',true)
        ->orderBy('created_at', 'desc')
        ->get();
        return response()->json([
            'success' => true,
            'data' => $featuredEvents
        ]);
    }
     public function trending()
    {
        $trendingEvents = Event::with('category')
            ->where('visibility', 'public')
             ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        return response()->json([
            'success' => true,
            'data' => $trendingEvents
        ]);
    }

}
