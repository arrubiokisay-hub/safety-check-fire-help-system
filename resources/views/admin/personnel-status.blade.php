<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personnel Status - Admin Panel</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background: url('{{ asset('images/bg.jpg') }}') no-repeat center center / cover;
            position: relative;
            overflow: hidden;
            display: flex; 

        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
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
            height: 100vh;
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
            height: 100vh;
        }

        .top-banner {
            background: rgba(40, 40, 40, 0.85);
            border-radius: 8px;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .top-banner p {
            font-size: 11px;
            color: #ccc;
            max-width: 200px;
            line-height: 1.4;
        }

        .metrics-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            flex-grow: 1;
            margin-left: 20px;
        }

        .metric-card {
            border-radius: 6px;
            padding: 10px;
            text-align: center;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .metric-card h4 {
            font-size: 10px;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .metric-card span {
            font-size: 18px;
            font-weight: bold;
        }

        .bg-green { background: #166534; }
        .bg-orange { background: #c2410c; }
        .bg-dark { background: #334155; }
        .bg-gray { background: #475569; }

        
        .filter-bar {
            display: flex;
            gap: 15px;
        }

        .search-input {
            flex-grow: 1;
            padding: 10px 15px;
            border-radius: 6px;
            border: none;
            background: rgba(245, 245, 245, 0.95);
            font-size: 12px;
            outline: none;
        }

        .status-select {
            width: 150px;
            padding: 10px;
            border-radius: 6px;
            border: none;
            background: rgba(245, 245, 245, 0.95);
            font-size: 12px;
            font-weight: bold;
            outline: none;
        }

        
        .table-card {
            background: rgba(245, 245, 245, 0.95);
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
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
        }

        
        .badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            text-align: center;
        }

        .badge-active { background: #4ade80; color: #064e3b; }
        .badge-onduty { background: #fb923c; color: #7c2d12; }
        .badge-offline { background: #94a3b8; color: #0f172a; }

        
        .btn-action {
            padding: 4px 14px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            color: white;
            box-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }

        .btn-view { background: #334155; }
        .btn-update { background: #f97316; }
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
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.incident-log') }}" class="sidebar-link">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Incident Log
                </a>
                <a href="{{ route('admin.personnel-status') }}" class="sidebar-link active">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Personnel Status
                </a>
                <a href="{{ route('admin.resident-management') }}" class="sidebar-link">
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
                    🚪 Log Out
                </button>
            </form>
        </div>
    </aside>

    
    <div class="main-content">
        <!-- Top Banner with Metrics -->
        <div class="top-banner">
            <p>Track responders on-duty, available and offline</p>
            <div class="metrics-container">
                <div class="metric-card bg-green">
                    <h4>Available</h4>
                    <span>{{ $availableCount ?? 12 }}</span>
                </div>
                <div class="metric-card bg-orange">
                    <h4>On-Duty</h4>
                    <span>{{ $onDutyCount ?? 12 }}</span>
                </div>
                <div class="metric-card bg-dark">
                    <h4>Offline</h4>
                    <span>{{ $offlineCount ?? 12 }}</span>
                </div>
                <div class="metric-card bg-gray">
                    <h4>Pending</h4>
                    <span>{{ $pendingCount ?? 12 }}</span>
                </div>
            </div>
        </div>

        
        <div class="filter-bar">
            <form action="{{ route('admin.personnel-status') }}" method="GET" style="display: flex; width: 100%; gap: 15px;">
                <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Search personnel name...">
                
                <select name="status" class="status-select" onchange="this.form.submit()">
                    <option value="All Status" {{ request('status') == 'All Status' ? 'selected' : '' }}>All Status</option>
                    <option value="Available" {{ request('status') == 'Available' ? 'selected' : '' }}>Available</option>
                    <option value="On-Duty" {{ request('status') == 'On-Duty' ? 'selected' : '' }}>On-Duty</option>
                    <option value="Offline" {{ request('status') == 'Offline' ? 'selected' : '' }}>Offline</option>
                </select>
            </form>
        </div>

        
        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Responder Name</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Last Check-in</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($personnel as $person)
                        <tr>
                            <td style="font-weight: bold;">{{ $person->name }}</td>
                            <td>{{ $person->role_title ?? 'Fire Suppression' }}</td>
                            <td>
                                @if($person->status == 'Available' || $person->status == 'Active')
                                    <span class="badge badge-active">Active</span>
                                @elseif($person->status == 'On-Duty')
                                    <span class="badge badge-onduty">On-Duty</span>
                                @else
                                    <span class="badge badge-offline">Offline</span>
                                @endif
                            </td>
                            <td>{{ $person->updated_at ? $person->updated_at->diffForHumans() : '2 mins ago' }}</td>
                            <td>
                                <button class="btn-action btn-view">View</button>
                                <button class="btn-action btn-update">Update</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 20px; color: #666;">No personnel found matching this status.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>