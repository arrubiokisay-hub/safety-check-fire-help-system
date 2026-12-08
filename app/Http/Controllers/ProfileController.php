<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $oldPhone = $user->phone;
        $oldName = $user->name;

        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'surname' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^09[0-9]{9}$/', 'unique:users,phone,' . $user->id],
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }

            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo = $path;
        }

        $fullName = trim($request->first_name . ' ' . ($request->middle_name ? $request->middle_name . ' ' : '') . $request->surname);

        $user->name = $fullName;
        $user->address = $request->address;
        $user->phone = $request->phone;
        $user->save();

        Resident::where('contact', $oldPhone)
            ->orWhere('name', $oldName)
            ->update([
                'name' => $fullName,
                'address' => $request->address,
                'contact' => $request->phone,
            ]);

        return back()->with('status', 'Profile updated successfully!');
    }
}