<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventRegistrationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
   
    /**
     * Store a newly created resource in storage.
     */
    // Event Regiseration API
    public function store(Request $request)
    {
         //
        $fields = $request->validate([
            'event_id' => 'required|exists:events,id',
        ]);

        $studentId = Auth::id();

        $alreadyRegistered = EventRegistration::where('event_id', $fields['event_id'])
            ->where('student_id', $studentId)
            ->exists();

        if ($alreadyRegistered) {
            return response()->json([
                'success' => false,
                'message' => 'You have already registered for this event!'
            ], 422);
        }

        $registration = EventRegistration::create([
            'event_id' => $fields['event_id'],
            'student_id' => $studentId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Event Registration Successful',
            'data' => $registration
        ], 201);
    }
 
    // View My Registrations API
    public function MyRegistrations(){
        $id = Auth::id();
        $registrations = EventRegistration::with('event')
        ->where('student_id',$id)
        ->get();
        return response()->json([
            'success' =>true,
            'total_registered' => $registrations->count(),
            'data' => $registrations
        ],200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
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
    // Cancel Registration API
    public function destroy(string $id)
    {
        $registration = EventRegistration::find($id);

        if (!$registration) {
            return response()->json([
                'success' => false,
                'message' => 'Registration Not Found'
            ], 404);
        }

        if ($registration->student_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $registration->delete();
        return response()->json([
            'success' => true,
            'message' => 'Registration Cancelled Successfully'
        ], 200);
    }
}
