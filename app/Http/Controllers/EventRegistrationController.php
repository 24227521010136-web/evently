<?php

namespace App\Http\Controllers;

use App\Models\EventRegistration;
use Illuminate\Http\Request;

class EventRegistrationController extends Controller
{
     public function RegisteredStudents(){
        $students = EventRegistration::with(['student','event'])->where('status','approved')->get();
        return view('admin.Registrations.index',compact('students'));
    }
}
