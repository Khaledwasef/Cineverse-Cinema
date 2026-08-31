<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        // Implementation for registration logic
        $validatedData = $request->validated();
        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'role' => 'visitor', // Default role
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('visitor.index')->with('success', 'Welcome to Cineverse!');
    }

    public function login(LoginRequest $request)
    {
        // Implementation for login logic
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            request()->session()->regenerate();
            $user = Auth::user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'visitor') {
                return redirect()->route('visitor.index');
            }
            // Authentication passed...


        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
