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
            'student_id' => 'required|exists:students,id',
        ]);
        // create record in EventRegistration table
        
        // check if the user has already registered for the event
        $registeredUser = EventRegistration::where('event_id',$fields['event_id'])
        ->where('student_id',$fields['student_id'])->exists();
        if($registeredUser){
            return response()->json([
                'success' => false,
                'message' => 'You have already registered for this event!'
                ],422);
            }
        $registration = EventRegistration::create($fields);
        return response()->json([
            'success'=> true,
            'message' => 'Event Registration Successful',
            'data' => $registration
        ],201);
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
        //
        $Registration = EventRegistration::find($id);
        if($Registration){
            $Registration->delete();
            return response()->json([
                'success' => true,
                'message' => 'Registration Cancelled Successfully'
            ],200);
        }
        return response()->json([
            'success' => false,
            'message' => 'Registration Not Found'
        ],404);
    }
}
