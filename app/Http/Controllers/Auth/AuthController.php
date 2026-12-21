<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Auth\Events\Registered;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // Display registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Process registration
    public function register(Request $request)
    {
        // Normalize email address
        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email')))
        ]);

        // Server-side validation
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'string',
                'confirmed',
                'max:72',
                Password::min(12)
            ],
        ]);

        // Create user and assign role
        $user = DB::transaction(function () use ($validated) {

            $role = Role::where('name', 'student')
                        ->firstOrFail();

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

            $user->roles()->attach($role->id);

            return $user;
        });

        
        event(new Registered($user));

            Auth::login($user);

            $request->session()->regenerate();

            return redirect()->route('verification.notice');

        
    }

// Display login page
public function showLogin()
{
    return view('auth.login');
}

// Process login
public function login(Request $request)
{
    $validated = $request->validate([
        'email' => ['required', 'string', 'email', 'max:255'],
        'password' => ['required', 'string', 'max:72'],
    ]);

    $validated['email'] = Str::lower(
        trim($validated['email'])
    );

    if (Auth::attempt($validated)) {

        // Prevent session fixation
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    return back()->withErrors([
        'email' => 'Invalid email address or password.',
    ])->onlyInput('email');
}
// Process logout
public function logout(Request $request)
{
    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect()->route('home');
}
}