<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { return view('login'); }
    public function showRegister() { return view('register'); }

    public function register(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->full_name,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'applicant',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Registration successful! You can now log in.']);
    }

    public function login(Request $request)
    {
        $credentials =$request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();$user = Auth::user();

            return response()->json([
                'status' => 'success',
                'message' => 'Login Successful! Redirecting...',
                'username' => $user->username,
                'role' => $user->role,
            ]);
        }

        return response()->json(['status' => 'error', 'message' => 'Invalid Username or Password!'], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        // Logout ke baad direct Home page par redirect
        return redirect()->route('home');
    }
}