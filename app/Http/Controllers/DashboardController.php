<?php

namespace App\Http\Controllers;

use App\Models\EmergencyReport;
use App\Models\Resident;
use App\Models\SafetyReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function adminDashboard()
    {
        $totalSafeResidents = SafetyReport::where('status_type', 'SAFE')->count();

        $activeFires = SafetyReport::where('status_type', 'HELP')->count()
            + EmergencyReport::whereIn('status', ['Pending', 'Dispatched', 'On Scene', 'On-Scene', 'On-Going', 'Under Investigation', 'Contained'])->count();

        $totalAlertsReceived = SafetyReport::count() + EmergencyReport::count();

        $pendingHelpRequests = SafetyReport::where('status_type', 'HELP')->count()
            + EmergencyReport::where('status', 'Pending')->count();

        $dispatchCenterOnline = 10;

        $helpCallQueue = SafetyReport::where('status_type', 'HELP')->count()
            + EmergencyReport::where('status', 'Queued')->count();

        $chartLabels = [];
        $safetySubmissions = [];
        $fireHelpRequests = [];

        for ($i = 4; $i >= 0; $i--) {
            $manilaDate = now('Asia/Manila')->subDays($i);
            $dateString = $manilaDate->toDateString();

            $chartLabels[] = $manilaDate->format('D j');
            $safetySubmissions[] = SafetyReport::where('status_type', 'SAFE')
                ->whereDate('created_at', $dateString)
                ->count();
            $fireHelpRequests[] = SafetyReport::where('status_type', 'HELP')
                ->whereDate('created_at', $dateString)
                ->count()
                + EmergencyReport::whereDate('created_at', $dateString)->count();
        }

        $incidents = EmergencyReport::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalSafeResidents',
            'activeFires',
            'totalAlertsReceived',
            'pendingHelpRequests',
            'dispatchCenterOnline',
            'helpCallQueue',
            'chartLabels',
            'safetySubmissions',
            'fireHelpRequests',
            'incidents'
        ));
    }

    public function toggleSafetyStatus(Request $request)
    {
        $validated = $request->validate([
            'user' => 'nullable|string',
            'isSafe' => 'required|boolean',
            'timestamp' => 'required|string',
        ]);

        $isSafe = $validated['isSafe'];
        $user = $validated['user'] ?? (auth()->check() ? auth()->user()->name : 'Resident');
        $timestamp = $validated['timestamp'];

        if (auth()->check()) {
            auth()->user()->update([
                'safety_status' => $isSafe ? 'SAFE' : 'UNSAFE',
            ]);
        }

        if (!$isSafe) {
            Log::emergency("EMERGENCY STATUS: Resident [{$user}] is NOT SAFE as of {$timestamp}");
        } else {
            Log::info("STATUS UPDATE: Resident [{$user}] is SAFE as of {$timestamp}");
        }

        return response()->json([
            'success' => true,
            'message' => 'Safety status updated successfully.',
            'status' => $isSafe ? 'SAFE' : 'NOT SAFE',
        ]);
    }

    public function submitFireHelpRequest(Request $request)
    {
        try {
            $validated = $request->validate([
                'user' => 'nullable|string',
                'details' => 'nullable|string|max:1000',
                'photo' => 'nullable|file|image|max:10240',
                'video' => 'nullable|file|mimes:mp4,mov,ogg,qt,avi|max:51200',
                'timestamp' => 'required|string',
            ]);

            $userName = $validated['user'] ?? (auth()->check() ? auth()->user()->name : 'Resident');
            $photoPath = $request->hasFile('photo') ? $request->file('photo')->store('emergency-photos', 'public') : null;
            $videoPath = $request->hasFile('video') ? $request->file('video')->store('emergency-videos', 'public') : null;

            EmergencyReport::create([
                'user_id' => auth()->id(),
                'details' => $validated['details'] ?? null,
                'photo_path' => $photoPath,
                'video_path' => $videoPath,
                'status' => 'Pending',
            ]);

            Log::emergency("🔥 FIRE EMERGENCY REQUEST: Resident [{$userName}] requested help at {$validated['timestamp']}.");

            return response()->json([
                'success' => true,
                'message' => 'Emergency Fire-Help Request sent to emergency services!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function incidentLog(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $hasSafetyStatus = Schema::hasColumn('safety_reports', 'status');

        $emergencyItems = EmergencyReport::with('user')->get()->map(function ($item) {
            return (object) [
                'id' => $item->id,
                'code' => 'INC-' . str_pad($item->id, 3, '0', STR_PAD_LEFT),
                'source_type' => 'emergency',
                'created_at' => $item->created_at,
                'type' => $item->details ? 'Fire Assistance' : 'General Emergency',
                'details' => $item->details ?? '',
                'location' => optional($item->user)->address ?: 'Barangay Canlanipa',
                'asset' => 'Unit 7',
                'status' => $item->status ?? 'Pending',
            ];
        });

        $safetyItems = SafetyReport::latest()->get()->map(function ($report) use ($hasSafetyStatus) {
            $isHelp = strtoupper((string) $report->status_type) === 'HELP';
            $defaultStatus = $isHelp ? 'Pending' : 'Resolved';
            $status = ($hasSafetyStatus && !empty($report->status)) ? $report->status : $defaultStatus;

            return (object) [
                'id' => $report->id,
                'code' => 'SR-' . str_pad($report->id, 3, '0', STR_PAD_LEFT),
                'source_type' => 'safety',
                'created_at' => $report->created_at,
                'type' => $isHelp ? 'Fire-Help Request' : 'Safety Check Report',
                'details' => $report->details ?? $report->message ?? '',
                'location' => $report->address ?? $report->location ?? 'Barangay Canlanipa',
                'asset' => 'Resident Hub',
                'status' => $status,
            ];
        });

        $combined = $emergencyItems->concat($safetyItems)->sortByDesc('created_at');

        if ($search !== '') {
            $lowerSearch = mb_strtolower($search);
            $combined = $combined->filter(function ($row) use ($lowerSearch) {
                return str_contains(mb_strtolower((string) $row->code), $lowerSearch)
                    || str_contains(mb_strtolower((string) $row->type), $lowerSearch)
                    || str_contains(mb_strtolower((string) $row->details), $lowerSearch)
                    || str_contains(mb_strtolower((string) $row->location), $lowerSearch)
                    || str_contains(mb_strtolower((string) $row->status), $lowerSearch);
            });
        }

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $incidents = new LengthAwarePaginator(
            $combined->forPage($currentPage, $perPage)->values(),
            $combined->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $totalLogs = EmergencyReport::count() + SafetyReport::count();
        $activeDispatched = EmergencyReport::where('status', 'Dispatched')->count()
            + ($hasSafetyStatus ? SafetyReport::where('status', 'Dispatched')->count() : 0);

        $manilaToday = now('Asia/Manila')->toDateString();
        $receivedToday = SafetyReport::whereDate('created_at', $manilaToday)->count()
            + EmergencyReport::whereDate('created_at', $manilaToday)->count();

        $falseAlarms = EmergencyReport::where('status', 'False Alarm')->count()
            + ($hasSafetyStatus ? SafetyReport::where('status', 'False Alarm')->count() : 0);

        return view('admin.incident-log', compact(
            'incidents',
            'totalLogs',
            'activeDispatched',
            'receivedToday',
            'falseAlarms'
        ));
    }

    public function updateIncidentStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Dispatched,On Scene,Contained,Resolved,False Alarm',
        ]);
        $incident = EmergencyReport::findOrFail($id);
        $incident->status = $validated['status'];
        $incident->save();

        return response()->json([
            'success' => true,
            'message' => 'Incident status updated successfully.',
            'new_status' => $incident->status,
        ]);
    }

    public function exportIncidentLogs()
    {
        $filename = 'incident-logs-' . date('Y-m-d') . '.csv';
        $incidents = EmergencyReport::with('user')->latest()->get();
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$filename",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($incidents) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['Incident ID', 'Timestamp', 'Resident User', 'Details', 'Status']);
            foreach ($incidents as $incident) {
                fputcsv($file, [
                    'INC-' . str_pad($incident->id, 3, '0', STR_PAD_LEFT),
                    $incident->created_at->format('Y-m-d h:i A'),
                    optional($incident->user)->name ?? 'Resident',
                    $incident->details ?? 'None',
                    $incident->status,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function personnelStatus(Request $request)
    {
        $baseQuery = User::query()
            ->whereNotNull('role')
            ->where('role', '!=', '')
            ->whereNotIn('role', ['user', 'resident']);

        $query = (clone $baseQuery);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->filled('status') && $request->status !== 'All Status') {
            $query->where('status', $request->status);
        }

        $personnel = $query->latest()->paginate(10)->appends($request->all());

        $availableCount = (clone $baseQuery)->where('status', 'Available')->count();
        $onDutyCount = (clone $baseQuery)->where('status', 'On-Duty')->count();
        $offlineCount = (clone $baseQuery)->where('status', 'Offline')->count();
        $pendingCount = (clone $baseQuery)->where('status', 'Pending')->count();

        return view('admin.personnel-status', compact(
            'personnel',
            'availableCount',
            'onDutyCount',
            'offlineCount',
            'pendingCount'
        ));
    }

    public function updatePersonnel(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:100',
            'status' => 'required|string|in:Available,On-Duty,Offline,Pending,Active',
        ]);

        $person = User::findOrFail($id);
        $person->update([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.personnel-status')
            ->with('success', 'Personnel details updated successfully.');
    }

    public function residentManagement(Request $request)
    {
        $query = Resident::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('address', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status != 'All Residents') {
            $query->where('status', $request->status);
        }

        $residents = $query->get();

        $totalHouseholds = Resident::count();
        $totalResidents = Resident::sum('household_members') ?: Resident::count();
        $specialNeedsCount = Resident::where('special_needs', 1)->orWhere('special_needs', true)->count();
        $activeResidentsCount = Resident::where('status', 'Active')->count();

        return view('admin.resident-management', compact(
            'residents',
            'totalHouseholds',
            'totalResidents',
            'specialNeedsCount',
            'activeResidentsCount'
        ));
    }

    public function reportsIndex(Request $request)
    {
        $activeReportsCount = SafetyReport::where('status_type', 'SAFE')->count();
        $resolvedReportsCount = SafetyReport::where('status_type', 'HELP')->count();
        $underInvestigationCount = SafetyReport::where('status_type', 'PENDING')->count();

        $reports = SafetyReport::latest()->paginate(10);

        return view('admin.reports', compact(
            'reports',
            'activeReportsCount',
            'resolvedReportsCount',
            'underInvestigationCount'
        ));
    }

    public function sosAlarmsIndex(Request $request)
    {
        $alarms = EmergencyReport::with('user')->latest()->paginate(10);

        return view('admin.sos-alarms', compact('alarms'));
    }

    public function updateSosAlarmAction(Request $request, $id)
{
    $validated = $request->validate([
        'status' => 'required|string|in:Pending Verification,Confirmed Emergency,Dispatched,On-Scene,On Scene,On-Going,Under Investigation,Resolved,False Alarm',
        'notes' => 'nullable|string|max:1000',
        'remarks' => 'nullable|string|max:1000',
        'unit_id' => 'nullable|string|max:100',
    ]);

    try {
        $alarm = EmergencyReport::with('user')->findOrFail($id);

        $newStatus = $validated['status'] === 'On Scene' ? 'On-Scene' : $validated['status'];
        $alarm->status = $newStatus;

        $notes = $validated['notes'] ?? null;
        $remarks = $validated['remarks'] ?? null;
        $unitId = $validated['unit_id'] ?? null;

        $extraNote = $notes ?: ($remarks ?: ($unitId ? "Assigned Unit: {$unitId}" : null));
        if ($extraNote) {
            $prefix = $alarm->details ? $alarm->details . ' | ' : '';
            $alarm->details = $prefix . $extraNote;
        }

        $alarm->save();

        return response()->json([
            'success' => true,
            'message' => 'SOS alarm updated successfully.',
            'status' => $alarm->status,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage(),
        ], 500);
    }
}

    public function storePersonnel(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:50',
            'role' => 'required|string|max:100',
            'status' => 'required|string|in:Available,On-Duty,Offline,Pending',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ];

        if (Schema::hasColumn('users', 'phone')) {
            $payload['phone'] = $validated['phone'] ?? 'N/A';
        }

        User::create($payload);

        return redirect()
            ->route('admin.personnel-status')
            ->with('success', 'Personnel account added successfully.');
    }

    public function sendBroadcast(Request $request)
{
    $validated = $request->validate([
        'channel' => 'required|string|in:push,sms',
        'area' => 'nullable|string|max:150',
        'message' => 'required|string|max:500',
    ]);

    $channelLabel = $validated['channel'] === 'sms' ? 'SMS Blast' : 'Push Notification';
    $area = $validated['area'] ?: 'Surigao / Caraga Region';
    $sender = auth()->check() ? auth()->user()->name : 'Admin';

    Log::alert("🚨 EMERGENCY {$channelLabel} by [{$sender}] to [{$area}]: {$validated['message']}");

    return response()->json([
        'success' => true,
        'message' => "{$channelLabel} sent to {$area}.",
    ]);
}

    public function updateSafetyReportStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:Pending,Dispatched,On Scene,Contained,Resolved,False Alarm',
        ]);

        $report = SafetyReport::findOrFail($id);

        if (Schema::hasColumn('safety_reports', 'status')) {
            $report->status = $validated['status'];
            $report->save();
        }

        return response()->json([
            'success' => true,
            'message' => 'Safety report status updated successfully.',
            'new_status' => $validated['status'],
        ]);
    }
}