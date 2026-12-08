<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Alarm - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { margin: 0; padding: 0; height: 100vh; background: url('{{ asset('images/bg.jpg') }}') no-repeat center center / cover; position: relative; overflow: hidden; display: flex; }
        body::before { content: ''; position: absolute; inset: 0; background: rgba(0, 0, 0, 0.4); z-index: 0; }
        
        .sidebar { width: 260px; background-color: #992222; color: white; display: flex; flex-direction: column; justify-content: space-between; padding: 25px 0; position: relative; z-index: 1000; box-shadow: 4px 0 10px rgba(0,0,0,0.3); flex-shrink: 0; height: 100vh; }
        .sidebar-header { text-align: center; padding: 0 20px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.15); margin-bottom: 15px; }
        .sidebar-header h1 { font-size: 16px; letter-spacing: 1px; font-weight: bold; }
        .sidebar-menu { list-style: none; padding: 0 12px; flex-grow: 1; display: flex; flex-direction: column; gap: 6px; }
        .sidebar-link { display: flex; align-items: center; gap: 12px; padding: 10px 16px; color: white; text-decoration: none; font-size: 13px; font-weight: bold; border-radius: 8px; transition: all 0.2s ease; }
        .sidebar-link:hover { background-color: rgba(153, 27, 27, 0.8); }
        .sidebar-link.active { background-color: #b91c1c; box-shadow: 0 2px 4px rgba(0,0,0,0.2); }
        .sidebar-footer { padding: 0 12px; }
        .logout-btn { background: none; border: none; color: white; display: flex; align-items: center; gap: 12px; padding: 12px 16px; font-size: 14px; font-weight: bold; cursor: pointer; width: 100%; border-radius: 8px; transition: background 0.2s; }
        .logout-btn:hover { background-color: rgba(153, 27, 27, 0.8); }

        .main-content { flex-grow: 1; padding: 25px; display: flex; flex-direction: column; gap: 20px; z-index: 10; overflow-y: auto; height: 100vh; }
        
        .glass-table th { padding: 12px 16px; font-size: 12px; color: #d1d5db; text-transform: uppercase; font-weight: 600; border-bottom: 1px solid rgba(255,255,255,0.15); }
        .glass-table td { padding: 14px 16px; font-size: 13px; color: #fff; border-bottom: 1px solid rgba(255,255,255,0.06); }
        
        #interactive-map { width: 100%; height: 100%; border-radius: 0.5rem; z-index: 10; }
    </style>
</head>
<body class="bg-slate-900 text-white flex h-screen overflow-hidden">

    
    <aside class="sidebar">
        <div>
            <div class="sidebar-header">
                <div style="width: 70px; height: 70px; margin: 0 auto 12px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.3);">
                    <img src="{{ asset('images/logo.png') }}" alt="BFP Logo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h1>ADMIN PANEL</h1>
            </div>
            
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.incident-log') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Incident Log
                </a>
                <a href="{{ route('admin.personnel-status') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Personnel Status
                </a>
                <a href="{{ route('admin.resident-management') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Resident Management
                </a>
                <a href="{{ route('admin.reports') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Reports
                </a>
                <a href="{{ route('admin.sos-alarms') }}" class="sidebar-link active">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    SOS Alarm
                </a>
            </nav>
        </div>
        
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    🚪 Log Out
                </button>
            </form>
        </div>
    </aside>

    
    <main class="main-content" style="background-image: linear-gradient(rgba(120, 20, 20, 0.15), rgba(80, 10, 10, 0.25)), url('{{ asset('images/bg.jpg') }}');">
        
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            
            
            <div class="bg-black/60 backdrop-blur-md border border-red-500/40 rounded-xl p-4 shadow-xl flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 text-red-400 font-bold text-sm mb-2">
                        <span>🚨 SOS ALARM RECEIVED</span>
                    </div>
                    <div class="text-xs space-y-1 text-gray-300">
                        <p><strong>Caller:</strong> Maria Magdalena</p>
                        <p><strong>Contact No. :</strong> 09882378732</p>
                        <p><strong>Location:</strong> Barangay Canlanipa, Surigao City</p>
                    </div>
                </div>
                <div class="mt-3 text-right">
                    <button class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-4 py-1.5 rounded shadow transition">Answer</button>
                </div>
            </div>

            
            <div class="hidden md:block"></div>

            
            <div class="bg-black/60 backdrop-blur-md border border-white/10 rounded-xl p-2 shadow-xl overflow-hidden relative h-36">
                <div id="interactive-map"></div>
            </div>

        </div>

        
        <div class="bg-black/50 backdrop-blur-md border border-white/10 rounded-xl p-6 shadow-xl flex-grow flex flex-col">
            <h2 class="text-sm font-bold tracking-wide text-gray-200 mb-4 uppercase">SOS Alarm Queue</h2>

            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left glass-table">
                    <thead>
                        <tr>
                            <th>Alarm ID</th>
                            <th>Alarm Type</th>
                            <th>Location</th>
                            <th>Received</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alarms as $index => $alarm)
                            @php
                                $status = $alarm->status ?? 'Pending Verification';
                                $badgeColor = match($status) {
                                    'Pending Verification' => 'bg-amber-500 text-black',
                                    'Confirmed Emergency'  => 'bg-rose-700 text-white',
                                    'On-Scene'             => 'bg-sky-600 text-white',
                                    'Resolved'             => 'bg-emerald-600 text-white',
                                    'False Alarm'          => 'bg-gray-600 text-white',
                                    default                => 'bg-amber-500 text-black'
                                };
                            @endphp
                            <tr>
                                <td class="font-semibold">SOS - {{ str_pad($alarm->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $alarm->alarm_type ?? 'Structure Fire' }}</td>
                                <td>{{ $alarm->location ?? 'Surigao City, Luneta' }}</td>
                                <td>{{ $alarm->created_at ? $alarm->created_at->format('m/d/Y [h:i A]') : '02/18/2025 [10:00 PM]' }}</td>
                                <td>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block {{ $badgeColor }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="#" class="bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow">
                                        {{ match($status) { 'Resolved' => 'View Report', 'False Alarm' => 'Log & Close', 'On-Scene' => 'Update', 'Confirmed Emergency' => 'Dispatch', default => 'Verify' } }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="font-semibold">SOS - 0001</td>
                                <td>Structure Fire</td>
                                <td>Surigao City, Luneta</td>
                                <td>02/18/2025 [10:00 PM]</td>
                                <td><span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500 text-black shadow-sm inline-block">Pending Verification</span></td>
                                <td class="text-center"><a href="#" class="bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow">Verify</a></td>
                            </tr>
                            <tr>
                                <td class="font-semibold">SOS - 0002</td>
                                <td>Vehicle Fire</td>
                                <td>Surigao City, Luneta</td>
                                <td>02/18/2025 [10:00 PM]</td>
                                <td><span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-700 text-white shadow-sm inline-block">Confirmed Emergency</span></td>
                                <td class="text-center"><a href="#" class="bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow">Dispatch</a></td>
                            </tr>
                            <tr>
                                <td class="font-semibold">SOS - 0003</td>
                                <td>Grass Fire</td>
                                <td>Surigao City, Luneta</td>
                                <td>02/18/2025 [10:00 PM]</td>
                                <td><span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-600 text-white shadow-sm inline-block">On-Scene</span></td>
                                <td class="text-center"><a href="#" class="bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow">Update</a></td>
                            </tr>
                            <tr>
                                <td class="font-semibold">SOS - 0004</td>
                                <td>Smoke Detected</td>
                                <td>Surigao City, Luneta</td>
                                <td>02/18/2025 [10:00 PM]</td>
                                <td><span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-600 text-white shadow-sm inline-block">Resolved</span></td>
                                <td class="text-center"><a href="#" class="bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow">View Report</a></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const surigaoCoord = [9.7898, 125.4999];

            const map = L.map('interactive-map', {
                zoomControl: false
            }).setView(surigaoCoord, 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            L.marker(surigaoCoord).addTo(map)
                .bindPopup('<b>Active SOS Dispatch</b><br>Surigao City Hub')
                .openPopup();
        });
    </script>
</body>
</html>