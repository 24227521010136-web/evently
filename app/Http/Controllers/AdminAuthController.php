<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    //
    public function showRegister()
    {
        return view('admin.auth.Register');
    }
    public function storeRegister(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:admins',
                'password' => 'required|string|min:6|max:6',
            ],
            [
                // Name messages
                'name.required' => 'Admin name is required.',
                'name.string' => 'Admin name must be a valid text.',
                'name.max' => 'Admin name cannot exceed 255 characters.',

                // Email messages
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'This email is already registered as an admin.',

                // Password messages
                'password.required' => 'Password is required.',
                'password.min' => 'Password must be exactly 6 characters.',
                'password.max' => 'Password must be exactly 6 characters.',
            ]
        );
        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
        $admin->save();
        return redirect()->route('admin.Login')
            ->with('success', 'Admin registered successfully. Please login.');
    }
    public function showLogin()
    {
        return view('admin.auth.Login');
    }
    public function authenticateUser(Request $request)
    {
        $request->validate([
            'user' => 'required|string',
            'password' => 'required|string|min:6|max:6',
        ], [
            'user.required' => 'Email or username is required.',
            'user.string' => 'Email or username must be a valid text.',
            'password.required' => 'Password is required.',
        ]);
        $login = $request->user;
        $admin = Admin::where('email', $login)
            ->orWhere('name', $login)
            ->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'loginError' => 'Invalid credentials. Please try again.',
            ])->withInput();
        }
        // session([
        //     'admin_logged_in' => true,
        //     'admin_id' => $admin->id,
        //     'admin_name' => $admin->name,
        // ]);
        Auth::guard('admin')->login($admin);

        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Login successful✅.  Welcome back, ' . $admin->name . '!');
    }
    public function logout(Request $request)
    {
       Auth::guard('admin')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()
        ->route('admin.Login')
        ->with('success', 'You have been successfully logged out!');
    }

}
