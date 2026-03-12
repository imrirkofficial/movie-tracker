<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // লগইন ফর্ম দেখানোর জন্য
    public function showLogin()
    {
        return view('auth.login');
    }

    // লগইন চেক করার জন্য
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('watchlist.index')->with('success', 'Welcome back, Admin!');
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
    }

    // লগআউট করার জন্য
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('watchlist.index')->with('success', 'Logged out successfully.');
    }
}