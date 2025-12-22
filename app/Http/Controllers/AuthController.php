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
        $validatedData = $request->validateWithBag('login',
            [
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8'],
            ],
            [
                // Email
                'email.required' => 'Please enter your email address.',
                'email.email' => 'Please enter a valid email address.',
                'email.max' => 'Email address cannot exceed 255 characters.',

                // Password
                'password.required' => 'Please enter your password.',
                'password.min' => 'Your password must be at least 8 characters long.'
            ]
        );

        if (Auth::attempt($validatedData)) {
            $request->session()->regenerate();
            return redirect('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'login' => 'The provided login credentials are incorrect.',
        ], 'login')->onlyInput('email');
    }

    // logout
    function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function register(Request $request)
    {
        $validatedData = $request->validateWithBag('register',
            [
                'name' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z\s]+$/'],
                'register-email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'password_confirmation' => ['required', 'string', 'min:8']
            ],
            [
                // Name
                'name.required' => 'Please enter your name.',
                'name.regex' => 'Your name may only contain letters and spaces.',
                'name.max' => 'Your name cannot exceed 255 characters.',

                // Email
                'register-email.required' => 'Please enter an email address.',
                'register-email.email' => 'Please enter a valid email address.',
                'register-email.unique' => 'An account with this email already exists.',
                'register-email.max' => 'Email address cannot exceed 255 characters.',

                // Password
                'password.required' => 'Please enter a password.',
                'password.min' => 'Your password must be at least 8 characters long.',
                'password.confirmed' => 'Passwords do not match.',

                // Password Confirmation
                'password_confirmation.required' => 'Please confirm your password.',
                'password_confirmation.min' => 'Your password confirmation must be at least 8 characters long.'

            ]
        );

        $user = new User();
        $user->name = $validatedData['name'];
        $user->email = $validatedData['register-email'];
        $user->password = Hash::make($validatedData['password']);
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Account created successfully. Welcome!');
    }
}
