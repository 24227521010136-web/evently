<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Events = Event::with('category')->get();
        return view('admin.Event.index', compact('Events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $EventCategory = EventCategory::all();
        return view('admin.Event.create',compact('EventCategory'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
        return redirect()->back()->withErrors(['error' => 'Admin login required']);
    }

        $admin = Auth::guard('admin')->user();

        $request->validate([
            'title' =>'required|string|max:255|unique:events,title',
            'description' => 'required|string',
            'event_category_id' => 'required|exists:event_categories,id',
            'venue' => 'required|string|max:255',
            'start_datetime' =>'required',
            'end_datetime' => 'required',
            'mode' => 'required',
            'max_participants' => 'required',
            'registration_deadline' => 'required',
            'is_featured' => 'required',
            'visibility' => 'required'
        ]);
        Event::create([
            'title' =>$request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'event_category_id' => $request->event_category_id,
            'venue' => $request->venue,
            'start_datetime' => $request->start_datetime,
            'end_datetime' => $request->end_datetime,
            'organizer_type' => 'admin',
            'organizer_id' =>  $admin->id,
            'created_by' => $admin->name,
            'mode' => $request->mode,
            'meeting_link' => $request->mode == 'online' || $request->mode == 'hybrid' ? $request->meeting_link : null,
            'max_participants' => $request->has('max_participants') ? $request->max_participants : null,
            'registration_deadline' => $request->has('registration_deadline') ? $request->registration_deadline : null,
            'banner_image' => $request->hasFile('banner_image') ? $request->file(key: 'banner_image')->store('event_banners', 'public') : null,
            'is_featured' => $request->is_featured,
            'visibility' => $request->visibility,
            'status' => 'approved'
        ]);
        return redirect()->route('event.index')->with('success','Event Created Successfully');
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
    public function edit(string $id)
    {
        //
        $event = Event::with('category')->findOrFail($id);
        $EventCategory = EventCategory::all();
        return view('admin.Event.edit',compact('event','EventCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $event = Event::findOrFail($id);
        $request->validate([
            'title' =>'required|string|max:255|unique:events,title,'.$event->id,
            'description' => 'required|string',
            'event_category_id' => 'required|exists:event_categories,id',
            'venue' => 'required|string|max:255',
            'start_datetime' =>'required',
            'end_datetime' => 'required',
            'mode' => 'required',
        ]);
        
        $updateData = [
            'title' =>$request->title,
            'slug' => Str::slug($request->title),
            'description' => $request->description,
            'event_category_id' => $request->event_category_id,
            'venue' => $request->venue,
            'start_datetime' => $request->start_datetime,
            'end_datetime' => $request->end_datetime,
            'mode' => $request->mode,
            'meeting_link' => $request->mode == 'online' || $request->mode == 'hybrid' ? $request->meeting_link : null,
            'max_participants' => $request->has('max_participants') ? $request->max_participants : null,
            'registration_deadline' => $request->has('registration_deadline') ? $request->registration_deadline : null,
            'is_featured' => $request->is_featured,
            'visibility' => $request->visibility,
        ];
        
        // Only update banner_image if a new file is uploaded
        if ($request->hasFile('banner_image')) {
            $updateData['banner_image'] = $request->file('banner_image')->store('event_banners', 'public');
        }
        
        $event->update($updateData);
        return redirect()->route('event.index')->with('success','Event Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $event = Event::findOrFail($id);
        $event->delete();
        return redirect()->route('event.index')->with('success', 'Event deleted successfully.');
    }
}
