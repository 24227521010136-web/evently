<?php

namespace App\Http\Controllers;

use App\Mail\StudentConfirmationMail;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Mail;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $EventRegistration = EventRegistration::with('event')->with('student')
        ->orderBy('created_at','desc')
        ->paginate(5);
        $Events = Event::orderBy('created_at', 'desc')
        ->paginate(perPage: 5);
        // $pendingRegistrations = EventRegistration::where('status', 'pending')->get();
        // $pendingEvents = Event::where('status','pending')->get();
        return view('admin.notifications.notifications', compact('EventRegistration', 'Events'));
    }
    
    public function updateStudentStatus($id,$status){
        $registration = EventRegistration::with('student')->with('event')->findOrFail($id);
        $registration->status = $status;
        $studentMailId = $registration->student->email;
        $registration->save();
        Mail::to($studentMailId)->send(new StudentConfirmationMail($registration));
        return redirect()->back()->with('success', 'Student status  updated successfully and Confirmation Mail Sent.');
    }
    public function updateEventStatus($id,$status){
        $event = Event::findOrFail($id);
        $event->status = $status;
        $event->save();
        return redirect()->back()->with('success', 'Event status updated successfully.');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function destroy(string $id)
    {
        //
    }
}
