<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index()
    {
        // Check if the user is already authenticated
        if (Auth::check()) {
            // Redirect to the dashboard if already logged in
            return redirect('/admin/dashboard');
        }
        // Show the login form if not authenticated
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|exists:users,email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            // Validation failed, redirect back with errors
            return redirect()->back()->with('error', $validator->errors()->first())->withInput();
        }
        $credentials = $request->only('email', 'password');
        $remembered = $request->has('remembered');

        if (Auth::attempt($credentials, $remembered)) {
            // Authentication passed, redirect to the dashboard
            return redirect('/admin/dashboard')->with('success', 'Login successful!');
        }

        // Authentication failed, redirect back with an error message
        return redirect()->back()->with('error', 'Invalid credentials')->withInput();
    }


    public function logout()
    {
        Auth::logout();
        return redirect('/admin/login')->with('success', 'Logout successful!');
    }
}
