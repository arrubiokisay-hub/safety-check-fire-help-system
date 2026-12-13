<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reports — Resident Safety Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', 'Arial', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-image: url('{{ asset('images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
            color: #ffffff;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.58);
            z-index: 0;
            pointer-events: none;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: #d1d1d1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.5);
            z-index: 10;
        }

        .sidebar-header {
            background: #f3a397;
            padding: 16px 20px;
            font-weight: 800;
            color: #111;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            border-bottom: 1px solid #c5baba;
        }

        .nav-list {
            list-style: none;
            padding: 10px 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-item.active {
            background-color: #b8b8b8;
        }

        .active-indicator {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background-color: #cc2222;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 22px;
            color: #111;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.15s ease;
        }

        .nav-item.active a {
            font-weight: 800;
            color: #000;
        }

        .nav-item a:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .logout-btn {
            background: transparent;
            border: none;
            color: #111;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0;
            width: 100%;
            text-align: left;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 32px 40px;
            overflow-y: auto;
            position: relative;
            z-index: 2;
        }

        .page-header-bar {
            max-width: 960px;
            margin: 0 auto 24px auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .hub-title {
            background: #181818;
            color: #ffffff;
            padding: 12px 32px;
            border-radius: 10px;
            font-size: 20px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border: 1px solid #2f2f2f;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.5);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .filter-select {
            background: rgba(24, 24, 24, 0.9);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            outline: none;
            cursor: pointer;
        }

        .new-report-btn {
            background: #b91c1c;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .new-report-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        .reports-container {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        /* Report Card */
        .report-card {
            background: rgba(110, 22, 20, 0.86);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 22px 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
            transition: transform 0.15s ease, border-color 0.2s ease;
        }

        .report-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.28);
        }

        .report-top-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            flex-wrap: wrap;
        }

        .report-meta-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .report-id-time {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            font-size: 13.5px;
            font-weight: 800;
            color: #ffffff;
        }

        .report-code {
            background: rgba(0, 0, 0, 0.35);
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            letter-spacing: 0.5px;
            color: #fde68a;
        }

        .report-location {
            font-size: 12.5px;
            color: #f3d5d2;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .badge-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 900;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-help {
            background: #ef4444;
            color: #ffffff;
        }

        .badge-safe {
            background: #22c55e;
            color: #0b2413;
        }

        .badge-status {
            background: #f59e0b;
            color: #111111;
        }

        .report-details-box {
            background: rgba(24, 10, 10, 0.52);
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #f9fafb;
            word-break: break-word;
        }

        .report-details-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #fca5a5;
            font-weight: 800;
            margin-bottom: 4px;
            display: block;
        }

        .report-media-grid {
            margin-top: 14px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 12px;
        }

        .report-media-item {
            border-radius: 8px;
            overflow: hidden;
            background: #000000;
            border: 1px solid rgba(255, 255, 255, 0.14);
            height: 140px;
        }

        .report-media-item img,
        .report-media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .report-footer-row {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .history-preview-pill {
            font-size: 12px;
            color: #fde68a;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .view-details-btn {
            background: #141414;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.25);
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .view-details-btn:hover {
            background: #272727;
            transform: translateY(-1px);
        }

        .empty-state {
            background: rgba(24, 24, 24, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            padding: 48px 24px;
            text-align: center;
            color: #e5e7eb;
        }

        .empty-state i {
            font-size: 36px;
            color: #fca5a5;
            margin-bottom: 12px;
        }

        /* Details & History Modal */
        .detail-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.78);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .detail-modal-card {
            background: #1b1414;
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 16px;
            width: 100%;
            max-width: 720px;
            max-height: 88vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.75);
        }

        .detail-modal-header {
            background: #7f1d1d;
            padding: 18px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .detail-modal-header h3 {
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 0.6px;
            color: #ffffff;
        }

        .close-detail-btn {
            background: rgba(0, 0, 0, 0.35);
            color: #ffffff;
            border: none;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-detail-btn:hover {
            background: rgba(0, 0, 0, 0.6);
        }

        .detail-modal-body {
            padding: 24px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .detail-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 12px;
        }

        .detail-info-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .detail-info-label {
            font-size: 11px;
            text-transform: uppercase;
            color: #fca5a5;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .detail-info-value {
            font-size: 13.5px;
            font-weight: 700;
            color: #ffffff;
            word-break: break-word;
        }

        .section-subheading {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 900;
            color: #fde68a;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .history-timeline {
            position: relative;
            padding-left: 24px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .history-timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 6px;
            bottom: 6px;
            width: 2px;
            background: rgba(255, 255, 255, 0.2);
        }

        .history-entry {
            position: relative;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 10px;
            padding: 12px 14px;
        }

        .history-entry::before {
            content: '';
            position: absolute;
            left: -21px;
            top: 16px;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #f59e0b;
            border: 2px solid #1b1414;
        }

        .history-entry-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .history-entry-title {
            font-size: 13px;
            font-weight: 800;
            color: #ffffff;
        }

        .history-entry-time {
            font-size: 11.5px;
            color: #cbd5e1;
            font-weight: 600;
        }

        .history-entry-note {
            font-size: 12.5px;
            color: #e2e8f0;
            line-height: 1.45;
        }

        @media (max-width: 820px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .main-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="sidebar-header">
                <div style="width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: #e63900; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <span>User Resident Module</span>
            </div>

            <ul class="nav-list">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    @if(request()->routeIs('dashboard'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('dashboard') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                    @if(request()->routeIs('reports*'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('reports') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                        <span>Reports</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('profile*') || request()->routeIs('my-profile*') ? 'active' : '' }}">
                    @if(request()->routeIs('profile*') || request()->routeIs('my-profile*'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('profile') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span>My Profile</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('emergency-contacts*') ? 'active' : '' }}">
                    @if(request()->routeIs('emergency-contacts*'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('emergency-contacts') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        <span>Emergency Contacts</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('safety-status*') ? 'active' : '' }}">
                    @if(request()->routeIs('safety-status*'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('safety-status') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                        <span>Safety Status</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('mapping*') ? 'active' : '' }}">
                    @if(request()->routeIs('mapping*'))
                        <div class="active-indicator"></div>
                    @endif
                    <a href="{{ route('mapping') }}">
                        <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.1V5l6 2.1v11.9z"/></svg>
                        <span>Navigation and Mapping</span>
                    </a>
                </li>
            </ul>
        </div>

        <div style="padding: 20px 22px; border-top: 1px solid #c5c5c5;">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header-bar">
            <h1 class="hub-title">My Emergency Reports</h1>

            <div class="header-actions">
                <select id="statusFilter" class="filter-select" onchange="filterReports()">
                    <option value="ALL">All Reports</option>
                    <option value="HELP">Need Help (HELP)</option>
                    <option value="SAFE">Safe Status (SAFE)</option>
                </select>

                <a href="{{ route('safety-status') }}" class="new-report-btn">
                    <i class="fa-solid fa-plus"></i> Submit New Report
                </a>
            </div>
        </div>

        <div class="reports-container" id="reportsList">
            @forelse($reports as $report)
                @php
                    $submittedTime = \Carbon\Carbon::parse($report->created_at)->setTimezone('Asia/Manila');
                    $updatedTime = $report->updated_at
                        ? \Carbon\Carbon::parse($report->updated_at)->setTimezone('Asia/Manila')
                        : $submittedTime;

                    $type = strtoupper($report->status_type ?? $report->type ?? 'HELP');
                    $workflowStatus = $report->status ?? ($type === 'HELP' ? 'Pending Response' : 'Logged');
                    $locationText = $report->location ?? $report->address ?? 'Location not specified';
                    $detailsText = $report->details ?? 'No additional details provided.';

                    $mediaItems = [];
                    if (!empty($report->media_path)) {
                        $decoded = is_array($report->media_path)
                            ? $report->media_path
                            : json_decode($report->media_path, true);
                        if (is_array($decoded)) {
                            foreach ($decoded as $path) {
                                $mediaItems[] = asset('storage/' . ltrim($path, '/'));
                            }
                        }
                    }
                    if (!empty($report->photo_path)) {
                        $mediaItems[] = asset('storage/' . ltrim($report->photo_path, '/'));
                    }
                    if (!empty($report->video_path)) {
                        $mediaItems[] = asset('storage/' . ltrim($report->video_path, '/'));
                    }

                    $historyEntries = [];
                    if (isset($report->histories) && count($report->histories) > 0) {
                        foreach ($report->histories as $h) {
                            $historyEntries[] = [
                                'title' => $h->title ?? ($h->status ?? 'Status Update'),
                                'time' => \Carbon\Carbon::parse($h->created_at)->setTimezone('Asia/Manila')->format('M d, Y - h:i A'),
                                'note' => $h->notes ?? $h->description ?? 'Report record updated.',
                            ];
                        }
                    } else {
                        $historyEntries[] = [
                            'title' => 'Report Submitted (' . $type . ')',
                            'time' => $submittedTime->format('M d, Y - h:i A'),
                            'note' => 'Submitted from ' . $locationText . ' — "' . \Illuminate\Support\Str::limit($detailsText, 120) . '"',
                        ];

                        if ($updatedTime->ne($submittedTime) || ($report->status && strtolower($report->status) !== 'pending')) {
                            $historyEntries[] = [
                                'title' => 'Current Status: ' . $workflowStatus,
                                'time' => $updatedTime->format('M d, Y - h:i A'),
                                'note' => $type === 'HELP'
                                    ? 'Emergency assistance report is logged in the Resident Safety Hub.'
                                    : 'Resident safety status recorded and visible to responders.',
                            ];
                        }
                    }

                    $payload = [
                        'id' => 'RPT-' . str_pad($report->id, 5, '0', STR_PAD_LEFT),
                        'type' => $type,
                        'status' => $workflowStatus,
                        'location' => $locationText,
                        'details' => $detailsText,
                        'submitted_at' => $submittedTime->format('M d, Y - h:i A'),
                        'updated_at' => $updatedTime->format('M d, Y - h:i A'),
                        'media' => $mediaItems,
                        'history' => $historyEntries,
                    ];
                @endphp

                <article class="report-card" data-type="{{ $type }}">
                    <div class="report-top-row">
                        <div class="report-meta-group">
                            <div class="report-id-time">
                                <span class="report-code">{{ $payload['id'] }}</span>
                                <span><i class="fa-regular fa-clock" style="margin-right: 4px; opacity: 0.85;"></i>{{ $payload['submitted_at'] }}</span>
                            </div>
                            <div class="report-location">
                                <i class="fa-solid fa-location-dot" style="color: #fca5a5;"></i>
                                <span>{{ $payload['location'] }}</span>
                            </div>
                        </div>

                        <div class="badge-group">
                            <span class="badge {{ $type === 'SAFE' ? 'badge-safe' : 'badge-help' }}">
                                <i class="fa-solid {{ $type === 'SAFE' ? 'fa-shield-halved' : 'fa-triangle-exclamation' }}"></i>
                                {{ $type }}
                            </span>
                            <span class="badge badge-status">{{ $workflowStatus }}</span>
                        </div>
                    </div>

                    <div class="report-details-box">
                        <span class="report-details-label">Report Details</span>
                        <p>{{ $payload['details'] }}</p>
                    </div>

                    @if(count($mediaItems) > 0)
                        <div class="report-media-grid">
                            @foreach($mediaItems as $mediaUrl)
                                @php $lowerUrl = strtolower(parse_url($mediaUrl, PHP_URL_PATH) ?? $mediaUrl); @endphp
                                <div class="report-media-item">
                                    @if(\Illuminate\Support\Str::endsWith($lowerUrl, ['.mp4', '.mov', '.webm']))
                                        <video controls preload="metadata">
                                            <source src="{{ $mediaUrl }}">
                                        </video>
                                    @else
                                        <img src="{{ $mediaUrl }}" alt="Report Attachment">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="report-footer-row">
                        <div class="history-preview-pill">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>{{ count($historyEntries) }} {{ \Illuminate\Support\Str::plural('history log', count($historyEntries)) }} • Last updated {{ $payload['updated_at'] }}</span>
                        </div>

                        <button type="button" class="view-details-btn" onclick='openReportModal(@json($payload))'>
                            <i class="fa-solid fa-file-lines"></i>
                            <span>Details &amp; History</span>
                        </button>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fa-regular fa-folder-open"></i>
                    <h2 style="font-size: 17px; font-weight: 800; margin-bottom: 6px;">No Emergency Reports Found</h2>
                    <p style="font-size: 13.5px; color: #cbd5e1; margin-bottom: 18px;">You haven't submitted any emergency or safety reports yet.</p>
                    <a href="{{ route('safety-status') }}" class="new-report-btn">
                        <i class="fa-solid fa-plus"></i> Go to Safety Status &amp; Assistance
                    </a>
                </div>
            @endforelse
        </div>
    </main>

    <!-- Details & History Modal -->
    <div class="detail-modal-overlay" id="reportDetailModal" onclick="closeModalOnBackdrop(event)">
        <div class="detail-modal-card">
            <div class="detail-modal-header">
                <h3 id="modalReportTitle">Report Details &amp; History</h3>
                <button type="button" class="close-detail-btn" onclick="closeReportModal()" aria-label="Close modal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="detail-modal-body">
                <div class="detail-info-grid">
                    <div class="detail-info-box">
                        <div class="detail-info-label">Report Type</div>
                        <div class="detail-info-value" id="modalReportType">—</div>
                    </div>
                    <div class="detail-info-box">
                        <div class="detail-info-label">Current Status</div>
                        <div class="detail-info-value" id="modalReportStatus">—</div>
                    </div>
                    <div class="detail-info-box">
                        <div class="detail-info-label">Submitted (Asia/Manila)</div>
                        <div class="detail-info-value" id="modalReportSubmitted">—</div>
                    </div>
                    <div class="detail-info-box">
                        <div class="detail-info-label">Location</div>
                        <div class="detail-info-value" id="modalReportLocation">—</div>
                    </div>
                </div>

                <div>
                    <div class="section-subheading">
                        <i class="fa-solid fa-align-left"></i> Full Details
                    </div>
                    <div class="report-details-box" id="modalReportDetails">—</div>
                </div>

                <div id="modalMediaSection" style="display: none;">
                    <div class="section-subheading">
                        <i class="fa-solid fa-photo-film"></i> Attached Media
                    </div>
                    <div class="report-media-grid" id="modalMediaGrid"></div>
                </div>

                <div>
                    <div class="section-subheading">
                        <i class="fa-solid fa-timeline"></i> Report History &amp; Timeline
                    </div>
                    <div class="history-timeline" id="modalHistoryTimeline"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterReports() {
            const selected = document.getElementById('statusFilter').value;
            const cards = document.querySelectorAll('#reportsList .report-card');
            cards.forEach(card => {
                const cardType = card.getAttribute('data-type');
                if (selected === 'ALL' || cardType === selected) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function openReportModal(data) {
            document.getElementById('modalReportTitle').textContent = `${data.id} — Details & History`;
            document.getElementById('modalReportType').textContent = data.type || '—';
            document.getElementById('modalReportStatus').textContent = data.status || '—';
            document.getElementById('modalReportSubmitted').textContent = data.submitted_at || '—';
            document.getElementById('modalReportLocation').textContent = data.location || '—';
            document.getElementById('modalReportDetails').textContent = data.details || 'No additional details provided.';

            const mediaSection = document.getElementById('modalMediaSection');
            const mediaGrid = document.getElementById('modalMediaGrid');
            mediaGrid.innerHTML = '';

            if (Array.isArray(data.media) && data.media.length > 0) {
                data.media.forEach(url => {
                    const cleanUrl = String(url);
                    const isVideo = /\.(mp4|mov|webm)(\?.*)?$/i.test(cleanUrl);
                    const item = document.createElement('div');
                    item.className = 'report-media-item';
                    item.innerHTML = isVideo
                        ? `<video controls preload="metadata"><source src="${escapeHtml(cleanUrl)}"></video>`
                        : `<img src="${escapeHtml(cleanUrl)}" alt="Report Attachment">`;
                    mediaGrid.appendChild(item);
                });
                mediaSection.style.display = '';
            } else {
                mediaSection.style.display = 'none';
            }

            const timeline = document.getElementById('modalHistoryTimeline');
            timeline.innerHTML = '';

            if (Array.isArray(data.history) && data.history.length > 0) {
                data.history.forEach(entry => {
                    const el = document.createElement('div');
                    el.className = 'history-entry';
                    el.innerHTML = `
                        <div class="history-entry-top">
                            <span class="history-entry-title">${escapeHtml(entry.title)}</span>
                            <span class="history-entry-time">${escapeHtml(entry.time)}</span>
                        </div>
                        <p class="history-entry-note">${escapeHtml(entry.note)}</p>
                    `;
                    timeline.appendChild(el);
                });
            } else {
                timeline.innerHTML = `<p class="history-entry-note">No history logs recorded for this report.</p>`;
            }

            document.getElementById('reportDetailModal').style.display = 'flex';
        }

        function closeReportModal() {
            document.getElementById('reportDetailModal').style.display = 'none';
        }

        function closeModalOnBackdrop(event) {
            if (event.target.id === 'reportDetailModal') {
                closeReportModal();
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeReportModal();
            }
        });
    </script>
</body>
</html>