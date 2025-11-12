<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{

    // Register api logic
    public function register(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users|unique:students',
            'password' => 'required|min:6|max:8',
            'phone_number' =>'required|min:10|max:12',
            'enrollment_number' =>'required|unique:students',
            'clg_name' => 'required',
            'course' =>'required',

        ]);
        // $user = User::create($fields);
          // Create user for login authentication
        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password']),
        ]);
          // Attach user_id in student record
        $fields['user_id'] = $user->id;
        $fields['password'] = Hash::make($fields['password']);

        // Create student record
       $student =  Student::create($fields);
        // $token = $user->createToken($request->name);
        $token = $user->createToken('student_token')->plainTextToken;

        // return $user;
        // return [
        //     'user' => $user,
        //     'token' => $token,
        // ];
        return response()->json([
            'student' => $student,
            'user' => $user,
            'token' => $token,
            'message' => ' Student Registered Successfully'
        ]);
    }
    // Login api logic 
    public function login(Request $request)
    {
        // return 'login';
        $request->validate([
            'email' => 'required|email|exists:users',
            'password' => 'required'
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.'
            ]);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        // return [
        //     'user' => $user,
        //     'token' => $token
        // ];
        return response()->json([
            'user' => $user,
            'token' => $token,
            'message' => 'Login Successful'
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'You are logged out'
        ]);
    }
}
