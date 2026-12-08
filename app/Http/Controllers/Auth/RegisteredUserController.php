<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone'             => ['required', 'string', 'regex:/^09[0-9]{9}$/'],
            'barangay'          => ['required', 'string', 'max:100'],
            'purok'             => ['required', 'string', 'max:100'],
            'street_address'    => ['required', 'string', 'max:255'],
            'landmark'          => ['required', 'string', 'max:255'],
            'latitude'          => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'         => ['nullable', 'numeric', 'between:-180,180'],
            'emergency_contact' => ['nullable', 'string', 'regex:/^09[0-9]{9}$/'],
            'password'          => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'phone'             => $validated['phone'],
            'barangay'          => $validated['barangay'],
            'purok'             => $validated['purok'],
            'street_address'    => $validated['street_address'],
            'landmark'          => $validated['landmark'],
            'latitude'          => $validated['latitude'] ?? null,
            'longitude'         => $validated['longitude'] ?? null,
            'emergency_contact' => $validated['emergency_contact'] ?? null,
            'password'          => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}