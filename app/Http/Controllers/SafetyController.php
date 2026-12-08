<?php

namespace App\Http\Controllers;

use App\Models\SafetyReport;
use Illuminate\Http\Request;

class SafetyController extends Controller
{
    public function index()
    {
        return view('safety-status');
    }

    public function store(Request $request)
    {
        $request->validate([
            'status_type' => 'required|in:SAFE,HELP',
            'location' => 'required|string|max:500',
            'details' => 'nullable|string',
            'media' => 'nullable|array|max:3',
            'media.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,mov|max:20480',
        ]);

        $mediaPaths = [];
        if ($request->hasFile('media')) {
            foreach ($request->file('media') as$file) {
                if ($file &&$file->isValid()) {
                    $mediaPaths[] =$file->store('safety_media', 'public');
                }
            }
        }

        SafetyReport::create([
            'user_id' => auth()->id(),
            'status_type' => $request->status_type,
            'location' => $request->location,
            'details' => $request->details,
            'media_path' => !empty($mediaPaths) ? json_encode($mediaPaths) : null,
        ]);

        return redirect()->back()->with('success', 'Assistance request submitted successfully!');
    }
}