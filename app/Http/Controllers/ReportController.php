<?php

namespace App\Http\Controllers;

use App\Models\SafetyReport;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $reports = SafetyReport::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reports', compact('reports'));
    }
}