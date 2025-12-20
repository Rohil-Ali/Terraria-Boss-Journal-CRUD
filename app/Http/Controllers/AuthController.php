<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function index() {
        return view('auth.login');
    }

    // login
    public function login(Request $request)
    {
        $validatedData = $request->validate(
            [
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string'],
            ],
            [
                // Email
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'Email address cannot exceed 255 characters.',

                // Password
                'password.required' => 'Please enter your password.',
            ]
        );

        if (Auth::attempt($validatedData)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'login' => 'The provided login credentials are incorrect.',
        ])->onlyInput('email');
    }

    // logout
    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // register page 
    // function registerIndex() {
    //     return view('auth.register');
    // }


    public function register(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                // Name
                'name.required' => 'Please enter your name.',
                'name.regex' => 'Your name may only contain letters and spaces.',
                'name.max' => 'Your name cannot exceed 255 characters.',

                // Email
                'email.required' => 'Please enter an email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.unique' => 'An account with this email already exists.',
                'email.max' => 'Email address cannot exceed 255 characters.',

                // Password
                'password.required' => 'Please enter a password.',
                'password.min' => 'Your password must be at least 8 characters long.',
                'password.confirmed' => 'Passwords do not match.',
            ]
        );

        $user = new User();
        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->password = Hash::make($validatedData['password']);
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Account created successfully. Welcome!');
    }
}
