<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Certificate;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    //
    public function scan($id)
    {
        $registration = EventRegistration::where('reg_id', $id)->first();
        if (!$registration) {
            return "Invalid QR Code";
        }
        // check if already scanned
        $exists = Attendance::where('registration_id', $registration->id)->exists();
        if ($exists) {
            return "Already Scanned!";
        }
        // Insert Attendance
        Attendance::create([
            'registration_id' => $registration->id,
            'event_id' => $registration->event_id,
            'scanned_at' => now()
        ]);
        Certificate::create([
            'registration_id' => $registration->id,
            'student_id' =>$registration->student_id,
            'event_id' =>$registration->event_id,
            'issued_at' => now()
        ]);
        return "✅ Attendance Marked and Certificate Generated Successfully";
    }
}
