<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($request->input('login'));
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if ($field === 'phone') {
            $loginValue = preg_replace('/\D/', '', $loginValue);
        }

        if (Auth::attempt([$field => $loginValue, 'password' => $request->input('password')])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($request->input('login'));
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        if ($field === 'phone') {
            $loginValue = preg_replace('/\D/', '', $loginValue);
        }

        if (Auth::attempt([$field => $loginValue, 'password' => $request->input('password')])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'login' => 'The provided phone number, email, or password does not match our records.',
        ])->onlyInput('login');
    }

    public function saveDraftLocation(Request $request)
    {
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^09[0-9]{9}$/'],
            'barangay' => ['nullable', 'string', 'max:255'],
            'purok' => ['nullable', 'string', 'max:255'],
            'street_address' => ['nullable', 'string', 'max:255'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'regex:/^[0-9]{11}$/'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'confirm_location' => ['nullable'],
        ]);

        $draftKey = 'reg_draft_' . $request->session()->getId();
        Cache::put($draftKey, $validated, now()->addHours(2));
        $request->session()->put('registration_draft', $validated);

        return response()->json([
            'ok' => true,
            'message' => 'Draft location saved.',
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone'],
            'barangay' => ['required', 'string', 'max:255'],
            'purok' => ['required', 'string', 'max:255'],
            'street_address' => ['required', 'string', 'max:255'],
            'landmark' => ['required', 'string', 'max:255'],
            'emergency_contact' => ['nullable', 'string', 'regex:/^[0-9]{11}$/'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'confirm_location' => ['accepted'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $addressParts = [
            $validated['street_address'],
            $validated['purok'],
            $validated['barangay'],
            'Near ' . $validated['landmark'],
        ];

        if (!empty($validated['emergency_contact'])) {
            $addressParts[] = 'Emergency Contact: ' . $validated['emergency_contact'];
        }

        $addressParts[] = "Coords: {$validated['latitude']}, {$validated['longitude']}";

        $fullAddress = implode(', ', $addressParts);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'address' => $fullAddress,
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'status' => 'Active',
            'role' => 'resident',
        ]);

        Resident::create([
            'name' => $user->name,
            'address' => $fullAddress,
            'contact' => $validated['phone'],
            'household_members' => 1,
            'status' => 'Active',
            'special_needs' => 0,
            'evac_assistance' => 'None',
        ]);

        Cache::forget('reg_draft_' . $request->session()->getId());
        $request->session()->forget('registration_draft');

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showAdminLoginForm()
    {
        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid admin credentials.',
        ]);
    }
}