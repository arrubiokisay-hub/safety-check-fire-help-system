<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resident Management - Admin Panel</title>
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
        }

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
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
            flex-shrink: 0;
            height: 100vh;
            pointer-events: auto;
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
            position: relative;
            z-index: 1001;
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
            position: relative;
            z-index: 1002;
            cursor: pointer;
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
            position: relative;
            z-index: 1001;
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

        .top-banner h2 {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 0.5px;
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

        .bg-red { background: #991b1b; }
        .bg-orange { background: #c2410c; }
        .bg-dark { background: #334155; }

        .filter-bar {
            display: flex;
            gap: 15px;
            background: rgba(245, 245, 245, 0.95);
            padding: 12px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            align-items: center;
        }

        .search-input-wrapper {
            position: relative;
            flex-grow: 1;
        }

        .search-input {
            width: 100%;
            padding: 10px 15px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 12px;
            outline: none;
        }

        .search-icon-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-weight: bold;
            color: #2563eb;
        }

        .status-select {
            width: 160px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            font-size: 12px;
            font-weight: bold;
            outline: none;
            color: #334155;
        }

        .table-card {
            background: rgba(245, 245, 245, 0.95);
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            overflow-x: auto;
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

        .address-cell {
            max-width: 260px;
            word-break: break-word;
            line-height: 1.4;
        }

        .badge {
            padding: 4px 14px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
            text-align: center;
        }

        .badge-active { background: #4ade80; color: #064e3b; }
        .badge-inactive { background: #f87171; color: #450a0a; }
        .badge-risk { background: #fb923c; color: #7c2d12; }
        .badge-none { background: #64748b; color: #ffffff; }

        .btn-action {
            padding: 4px 14px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            border: none;
            cursor: pointer;
            color: white;
            box-shadow: 0 1px 2px rgba(0,0,0,0.2);
            text-decoration: none;
            display: inline-block;
        }

        .btn-view { background: #166534; }
        .btn-view:hover { background: #15803d; }

        /* Resident Profile Modal */
        .profile-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 16px;
        }

        .profile-modal-backdrop.open {
            display: flex;
        }

        .profile-modal-card {
            background: #1e293b;
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.45);
        }

        .profile-modal-header {
            background: #992222;
            color: #ffffff;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .profile-modal-header h3 {
            font-size: 15px;
            font-weight: bold;
        }

        .profile-modal-close {
            background: none;
            border: none;
            color: #ffffff;
            font-size: 20px;
            line-height: 1;
            cursor: pointer;
        }

        .profile-modal-body {
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            font-size: 12px;
        }

        .profile-field {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding-bottom: 8px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .profile-field:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .profile-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            font-weight: bold;
        }

        .profile-value {
            color: #f1f5f9;
            font-size: 12px;
            word-break: break-word;
        }

        .profile-modal-footer {
            padding: 12px 18px;
            background: #0f172a;
            display: flex;
            justify-content: flex-end;
        }

        .btn-modal-close {
            background: #b91c1c;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            padding: 7px 16px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-modal-close:hover {
            background: #dc2626;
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
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    SOS Alarm
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <div class="top-banner">
            <h2>Resident Management</h2>
            <div class="metrics-container">
                <div class="metric-card bg-red">
                    <h4>Household</h4>
                    <span>{{ $totalHouseholds }}</span>
                </div>
                <div class="metric-card bg-orange">
                    <h4>Total Residents</h4>
                    <span>{{ $totalResidents }}</span>
                </div>
                <div class="metric-card bg-dark">
                    <h4>Special Needs</h4>
                    <span>{{ $specialNeedsCount }}</span>
                </div>
                <div class="metric-card bg-dark">
                    <h4>Active</h4>
                    <span>{{ $activeResidentsCount }}</span>
                </div>
            </div>
        </div>

        <div class="filter-bar">
            <form action="{{ route('admin.resident-management') }}" method="GET" style="display: flex; width: 100%; gap: 15px; align-items: center;">
                <div class="search-input-wrapper">
                    <input type="text" name="search" class="search-input" value="{{ request('search') }}" placeholder="Search...">
                    <button type="submit" class="search-icon-btn">🔍</button>
                </div>

                <select name="status" class="status-select" onchange="this.form.submit()">
                    <option value="All Residents" {{ request('status') == 'All Residents' ? 'selected' : '' }}>All Residents</option>
                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </form>
        </div>

        @php
            $userPhonesByName = \App\Models\User::whereNotNull('phone')->pluck('phone', 'name');
        @endphp

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Resident Name</th>
                        <th>Address</th>
                        <th>Contact</th>
                        <th>Household Members</th>
                        <th>Evac Assistance</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($residents as $resident)
                        @php
                            $contactNumber = $resident->contact
                                ?? $resident->phone
                                ?? $resident->contact_number
                                ?? $resident->mobile
                                ?? $resident->mobile_number
                                ?? optional($resident->user)->phone
                                ?? optional($resident->user)->contact
                                ?? ($userPhonesByName[$resident->name] ?? null)
                                ?? 'N/A';

                            $isHighRisk = ($resident->evac_assistance ?? '') === 'High Risk' || ($resident->risk_level ?? '') === 'High Risk';
                            $evacText = $resident->evac_assistance ?? ($isHighRisk ? 'High Risk Assistance Needed' : 'Standard Evacuation');
                            $specialNeedsText = !empty($resident->special_needs)
                                ? (is_string($resident->special_needs) ? $resident->special_needs : 'Yes')
                                : 'None';
                        @endphp
                        <tr>
                            <td style="font-weight: bold;">{{ $resident->name }}</td>
                            <td class="address-cell">{{ $resident->address ?? 'Surigao City' }}</td>
                            <td>{{ $contactNumber }}</td>
                            <td>{{ $resident->household_members ?? 1 }}</td>
                            <td>
                                <button
                                    type="button"
                                    class="btn-action btn-view view-resident-btn"
                                    data-name="{{ $resident->name ?? 'Resident' }}"
                                    data-address="{{ $resident->address ?? 'Surigao City' }}"
                                    data-contact="{{ $contactNumber }}"
                                    data-household="{{ $resident->household_members ?? 1 }}"
                                    data-evac="{{ $evacText }}"
                                    data-special-needs="{{ $specialNeedsText }}"
                                    data-status="{{ $resident->status ?? 'Active' }}"
                                >
                                    View
                                </button>
                            </td>
                            <td>
                                @if($resident->status == 'Active')
                                    <span class="badge badge-active">Active</span>
                                @else
                                    <span class="badge badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                @if($isHighRisk)
                                    <span class="badge badge-risk">High Risk</span>
                                @else
                                    <span class="badge badge-none">None</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 20px; color: #666;">No resident records found in the database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Resident Profile Modal -->
    <div id="residentProfileModal" class="profile-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="residentProfileTitle">
        <div class="profile-modal-card">
            <div class="profile-modal-header">
                <h3 id="residentProfileTitle">Resident Profile</h3>
                <button type="button" id="closeResidentProfileX" class="profile-modal-close" aria-label="Close">&times;</button>
            </div>
            <div class="profile-modal-body">
                <div class="profile-field">
                    <span class="profile-label">Resident Name</span>
                    <span id="rpName" class="profile-value" style="font-weight: bold;"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Address</span>
                    <span id="rpAddress" class="profile-value"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Contact Number</span>
                    <span id="rpContact" class="profile-value"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Household Members</span>
                    <span id="rpHousehold" class="profile-value"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Evacuation Assistance</span>
                    <span id="rpEvac" class="profile-value"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Special Needs</span>
                    <span id="rpSpecialNeeds" class="profile-value"></span>
                </div>
                <div class="profile-field">
                    <span class="profile-label">Status</span>
                    <span id="rpStatus" class="profile-value"></span>
                </div>
            </div>
            <div class="profile-modal-footer">
                <button type="button" id="closeResidentProfileBtn" class="btn-modal-close">Close</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('residentProfileModal');
            const closeBtn = document.getElementById('closeResidentProfileBtn');
            const closeX = document.getElementById('closeResidentProfileX');

            function closeModal() {
                modal.classList.remove('open');
            }

            document.querySelectorAll('.view-resident-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('rpName').textContent = this.dataset.name || 'Resident';
                    document.getElementById('rpAddress').textContent = this.dataset.address || 'Surigao City';
                    document.getElementById('rpContact').textContent = this.dataset.contact || 'N/A';
                    document.getElementById('rpHousehold').textContent = this.dataset.household || '1';
                    document.getElementById('rpEvac').textContent = this.dataset.evac || 'Standard Evacuation';
                    document.getElementById('rpSpecialNeeds').textContent = this.dataset.specialNeeds || 'None';
                    document.getElementById('rpStatus').textContent = this.dataset.status || 'Active';

                    modal.classList.add('open');
                });
            });

            closeBtn.addEventListener('click', closeModal);
            closeX.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
        });
    </script>

</body>
</html>