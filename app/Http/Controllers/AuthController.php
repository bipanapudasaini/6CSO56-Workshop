<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle registration
    public function register(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Create new user
        $user = User::create($validated);

        // Log in the registered user
        Auth::login($user);

        // Regenerate session
        $request->session()->regenerate();

        // Redirect to courses page
        return redirect('/courses');
    }

// Show login form
public function showLogin()
{
    return view('auth.login');
}

// Handle login
public function login(Request $request)
{
    // Validate input
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // Attempt to authenticate
    if (Auth::attempt($credentials)) {

        // Regenerate session
        $request->session()->regenerate();

        // Redirect to courses
        return redirect('/courses');
    }

    // If credentials are incorrect
    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}

// Handle logout
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/login');
}


}
