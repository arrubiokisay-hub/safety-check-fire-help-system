<?php

namespace App\Http\Controllers;

use App\Models\SafetyReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = SafetyReport::where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($report) {
                $urls = [];

                $rawMedia = $report->media_path;
                $mediaPaths = is_array($rawMedia)
                    ? $rawMedia
                    : (json_decode((string) $rawMedia, true) ?: []);

                foreach ($mediaPaths as $path) {
                    if (!empty($path)) {
                        $urls[] = Storage::disk('public')->url(ltrim((string) $path, '/'));
                    }
                }

                if (!empty($report->photo_path)) {
                    $urls[] = Storage::disk('public')->url(ltrim((string) $report->photo_path, '/'));
                }

                if (!empty($report->video_path)) {
                    $urls[] = Storage::disk('public')->url(ltrim((string) $report->video_path, '/'));
                }

                $report->media_urls = $urls;

                return $report;
            });

        return view('reports', compact('reports'));
    }
}