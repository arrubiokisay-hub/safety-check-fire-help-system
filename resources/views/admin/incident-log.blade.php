<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Incident Log and Handling Controls - Admin Panel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: linear-gradient(rgba(120, 20, 20, 0.15), rgba(80, 10, 10, 0.25)),
                        url('{{ asset('images/bg.jpg') }}') no-repeat center center / cover;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.25);
            z-index: 0;
        }

        .sidebar {
            width: 260px;
            background-color: #992222;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 25px 0;
            position: relative;
            z-index: 100;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
            flex-shrink: 0;
        }

        .sidebar-header {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 15px;
        }

        .sidebar-header h1 {
            font-size: 16px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0 12px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .sidebar-link svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .sidebar-link:hover {
            background-color: rgba(153, 27, 27, 0.8);
        }

        .sidebar-link.active {
            background-color: #b91c1c;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .sidebar-footer {
            padding: 0 12px;
        }

        .logout-btn {
            background: none;
            border: none;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            border-radius: 8px;
            transition: background 0.2s;
        }

        .logout-btn svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .logout-btn:hover {
            background-color: rgba(153, 27, 27, 0.8);
        }

        .main-content {
            flex-grow: 1;
            padding: 25px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 10;
            overflow-y: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .page-header h1 {
            font-size: 16px;
            letter-spacing: 0.5px;
            font-weight: bold;
        }

        .export-btn {
            background: #475569;
            color: white;
            padding: 6px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .metrics-top {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .metric-card {
            border-radius: 6px;
            padding: 12px;
            text-align: center;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .metric-card h4 {
            font-size: 10px;
            color: rgba(255,255,255,0.85);
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .metric-card span {
            font-size: 18px;
            font-weight: bold;
        }

        .bg-dark-card { background: #334155; }
        .bg-green-card { background: #166534; }
        .bg-blue-card { background: #1e40af; }
        .bg-red-card { background: #991b1b; }

        .search-container {
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 10px 15px;
            border-radius: 6px;
            border: none;
            background: rgba(245, 245, 245, 0.95);
            font-size: 12px;
            color: #1e293b;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            outline: none;
        }

        .search-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #2563eb;
            font-weight: bold;
        }

        .table-card {
            background: rgba(245, 245, 245, 0.95);
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            overflow-x: auto;
        }

        .table-card h3 {
            font-size: 11px;
            color: #333;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            text-align: left;
        }

        th {
            color: #475569;
            padding: 8px;
            background: #e2e8f0;
            font-weight: bold;
            border-bottom: 1px solid #cbd5e1;
        }

        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e293b;
            vertical-align: top;
        }

        .location-cell {
            max-width: 240px;
            word-break: break-word;
            line-height: 1.4;
        }

        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            text-align: center;
        }

        .badge-dispatched { background: #4ade80; color: #064e3b; }
        .badge-onscene { background: #facc15; color: #713f12; }
        .badge-contained { background: #fb923c; color: #7c2d12; }
        .badge-resolved { background: #38bdf8; color: #0c4a6e; }
        .badge-false { background: #f87171; color: #450a0a; }
        .badge-pending { background: #cbd5e1; color: #334155; }

        .action-select {
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            cursor: pointer;
            outline: none;
            color: #1e293b;
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="sidebar-header">
                <div style="width: 70px; height: 70px; margin: 0 auto 12px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.3);">
                    <img src="{{ asset('images/logo.png') }}" alt="BFP Logo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <h1>ADMIN PANEL</h1>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.incident-log') }}" class="sidebar-link {{ request()->routeIs('admin.incident-log') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Incident Log
                </a>
                <a href="{{ route('admin.personnel-status') }}" class="sidebar-link {{ request()->routeIs('admin.personnel-status') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Personnel Status
                </a>
                <a href="{{ route('admin.resident-management') }}" class="sidebar-link {{ request()->routeIs('admin.resident-management') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Resident Management
                </a>
                <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Reports
                </a>
                <a href="{{ route('admin.sos-alarms') }}" class="sidebar-link {{ request()->routeIs('admin.sos-alarms') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    SOS Alarm
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="page-header">
            <h1>Incident Log and Handling Controls</h1>
            <a href="{{ route('admin.incident-log.export') }}" class="export-btn">Export log: [PDF/CSV]</a>
        </div>

        <div class="metrics-top">
            <div class="metric-card bg-dark-card">
                <h4>TOTAL LOGS</h4>
                <span>{{ $totalLogs ?? 0 }}</span>
            </div>
            <div class="metric-card bg-green-card">
                <h4>ACTIVE DISPATCHED</h4>
                <span>{{ $activeDispatched ?? 0 }}</span>
            </div>
            <div class="metric-card bg-blue-card">
                <h4>RECEIVED TODAY</h4>
                <span>{{ $receivedToday ?? 0 }}</span>
            </div>
            <div class="metric-card bg-red-card">
                <h4>FALSE ALARMS</h4>
                <span>{{ $falseAlarms ?? 0 }}</span>
            </div>
        </div>

        <div class="search-container">
            <form action="{{ route('admin.incident-log') }}" method="GET">
                <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Search incidents by ID, details, or status...">
                <span class="search-icon">🔍</span>
            </form>
        </div>

        <div class="table-card">
            <h3>FILTER INCIDENTS</h3>
            <table>
                <thead>
                    <tr>
                        <th>Incident ID</th>
                        <th>Timestamp</th>
                        <th>Type</th>
                        <th>Severity ↕</th>
                        <th>Location ↕</th>
                        <th>Involved Assets ↕</th>
                        <th>Status ↕</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($incidents as $incident)
                        @php
                            $sourceType = $incident->source_type ?? 'emergency';
                            $statusVal = $incident->status ?? 'Pending';
                            $badgeClass = match ($statusVal) {
                                'Dispatched' => 'badge-dispatched',
                                'On Scene', 'On-Scene' => 'badge-onscene',
                                'Contained' => 'badge-contained',
                                'Resolved' => 'badge-resolved',
                                'False Alarm' => 'badge-false',
                                default => 'badge-pending',
                            };
                        @endphp
                        <tr>
                            <td>{{ $incident->code ?? ('INC-' . str_pad($incident->id, 3, '0', STR_PAD_LEFT)) }}</td>
                            <td>{{ \Carbon\Carbon::parse($incident->created_at)->setTimezone('Asia/Manila')->format('Y-m-d h:i A') }}</td>
                            <td>{{ $incident->type ?? ($incident->details ? 'Fire Assistance' : 'General Emergency') }}</td>
                            <td><span style="color: #c62828; font-weight: bold;">High / Critical</span></td>
                            <td class="location-cell">{{ $incident->location ?? 'Barangay Canlanipa' }}</td>
                            <td>{{ $incident->asset ?? 'Unit 7' }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $statusVal }}</span></td>
                            <td>
                                <select class="action-select" onchange="updateIncidentStatus('{{ $sourceType }}', {{ $incident->id }}, this.value, this)">
                                    <option value="" disabled selected>Update Status</option>
                                    <option value="Dispatched">Dispatched</option>
                                    <option value="On Scene">On Scene</option>
                                    <option value="Contained">Contained</option>
                                    <option value="Resolved">Resolved</option>
                                    <option value="False Alarm">False Alarm</option>
                                </select>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 20px; color: #666;">No incident records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        async function updateIncidentStatus(sourceType, id, newStatus, selectEl) {
            if (!newStatus) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const url = sourceType === 'safety'
                ? `/admin/incident-log/safety/${id}/update-status`
                : `/admin/incident-log/${id}/update-status`;

            if (selectEl) selectEl.disabled = true;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success !== false) {
                    window.location.reload();
                } else {
                    alert(data.message || `Failed to update incident status (HTTP ${response.status}).`);
                    if (selectEl) {
                        selectEl.disabled = false;
                        selectEl.selectedIndex = 0;
                    }
                }
            } catch (error) {
                alert('Network error while updating incident status.');
                if (selectEl) {
                    selectEl.disabled = false;
                    selectEl.selectedIndex = 0;
                }
            }
        }
    </script>
</body>
</html>