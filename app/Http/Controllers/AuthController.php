<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RegistrationKey;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            if (Auth::user()->is_admin) {
                return redirect()->intended('/admin');
            }
            
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show the registration key form.
     */
    public function showKeyForm()
    {
        return view('auth.key');
    }

    /**
     * Verify registration key and show registration form.
     */
    public function verifyKey(Request $request)
    {
        $request->validate([
            'registration_key' => 'required|string',
        ]);

        $key = RegistrationKey::where('key', strtoupper($request->registration_key))->first();

        if (!$key || !$key->isValid()) {
            return back()->withErrors([
                'registration_key' => 'Invalid or expired registration key.',
            ]);
        }

        // Store the key in session for registration
        $request->session()->put('verified_key', $key->key);

        return redirect()->route('register.form');
    }

    /**
     * Show the registration form (after key verification).
     */
    public function showRegisterForm(Request $request)
    {
        if (!$request->session()->has('verified_key')) {
            return redirect()->route('register.key')
                ->withErrors(['key' => 'Please enter a valid registration key first.']);
        }

        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        if (!$request->session()->has('verified_key')) {
            return redirect()->route('register.key')
                ->withErrors(['key' => 'Please enter a valid registration key first.']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $keyValue = $request->session()->get('verified_key');
        $key = RegistrationKey::where('key', $keyValue)->first();

        if (!$key || !$key->isValid()) {
            $request->session()->forget('verified_key');
            return redirect()->route('register.key')
                ->withErrors(['key' => 'Registration key is no longer valid.']);
        }

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => true,
        ]);

        // Mark key as used
        $key->markAsUsed($user);

        // Clear the session
        $request->session()->forget('verified_key');

        // Log the user in
        Auth::login($user);

        return redirect('/')->with('success', 'Registration successful! Welcome!');
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
