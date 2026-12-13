<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Official Records - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                    <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-8 bg-cover bg-center space-y-6" style="background-image: linear-gradient(rgba(120, 20, 20, 0.15), rgba(80, 10, 10, 0.25)), url('{{ asset('images/bg.jpg') }}');">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-xl font-bold tracking-wide text-gray-100">Reports and Official Records</h1>

        
        </div>

        <!-- Summary Counts -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div class="bg-emerald-700/90 border border-emerald-400/20 rounded-xl p-4 shadow">
                <div class="text-xs uppercase tracking-wider text-emerald-100 font-semibold">Safe Reports</div>
                <div class="text-2xl font-bold mt-1">{{ $activeReportsCount ?? 0 }}</div>
            </div>
            <div class="bg-red-700/90 border border-red-400/20 rounded-xl p-4 shadow">
                <div class="text-xs uppercase tracking-wider text-red-100 font-semibold">Help Reports</div>
                <div class="text-2xl font-bold mt-1">{{ $resolvedReportsCount ?? 0 }}</div>
            </div>
            <div class="bg-amber-700/90 border border-amber-400/20 rounded-xl p-4 shadow">
                <div class="text-xs uppercase tracking-wider text-amber-100 font-semibold">Pending / Other</div>
                <div class="text-2xl font-bold mt-1">{{ $underInvestigationCount ?? 0 }}</div>
            </div>
        </div>

        <!-- Submitted Resident Safety Reports -->
        <div class="bg-black/50 backdrop-blur-md border border-white/10 rounded-xl p-6 shadow-xl space-y-4">
            <h2 class="text-lg font-semibold text-gray-100 border-b border-white/10 pb-2">
                Submitted Resident Safety Reports (<span id="adminReportsCount">{{ method_exists($reports, 'total') ? $reports->total() : $reports->count() }}</span>)
            </h2>

            <div class="space-y-4" id="adminReportsList">
                @forelse($reports as $report)
                    @php
                        $type = strtoupper($report->status_type ?? 'HELP');
                        $workflowStatus = $report->status ?? ($type === 'HELP' ? 'Pending Response' : 'Logged');
                        $submittedCarbon = \Carbon\Carbon::parse($report->created_at)->setTimezone('Asia/Manila');
                        $updatedCarbon = $report->updated_at
                            ? \Carbon\Carbon::parse($report->updated_at)->setTimezone('Asia/Manila')
                            : $submittedCarbon;

                        $submittedManila = $submittedCarbon->format('M d, Y - h:i A');
                        $updatedManila = $updatedCarbon->format('M d, Y - h:i A');
                        $locationText = $report->location ?? 'Not specified';
                        $detailsText = $report->details ?? 'No details provided.';

                        $mediaUrls = [];
                        if (!empty($report->media_path)) {
                            $decoded = is_array($report->media_path) ? $report->media_path : json_decode($report->media_path, true);
                            if (is_array($decoded)) {
                                foreach ($decoded as $path) {
                                    $mediaUrls[] = asset('storage/' . ltrim($path, '/'));
                                }
                            }
                        }

                        $detailPayload = [
                            'code' => 'RPT-' . str_pad($report->id, 5, '0', STR_PAD_LEFT),
                            'resident_id' => $report->user_id ?? 'N/A',
                            'type' => $type,
                            'status' => $workflowStatus,
                            'location' => $locationText,
                            'details' => $detailsText,
                            'submitted_at' => $submittedManila,
                            'updated_at' => $updatedManila,
                            'media' => $mediaUrls,
                        ];
                    @endphp

                    <div class="admin-report-item bg-gray-900/80 border border-white/10 rounded-xl p-4 space-y-3" data-type="{{ $type }}">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-white/10 pb-2">
                            <div class="flex items-center gap-3 flex-wrap">
                                <span class="font-mono text-xs bg-white/10 text-amber-300 px-2.5 py-1 rounded font-bold">
                                    {{ $detailPayload['code'] }}
                                </span>
                                <span class="text-sm font-semibold text-white">
                                    Resident ID: {{ $detailPayload['resident_id'] }}
                                </span>
                                <span class="text-xs text-gray-400">
                                    {{ $submittedManila }}
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $type === 'SAFE' ? 'bg-emerald-600 text-white' : ($type === 'HELP' ? 'bg-red-600 text-white' : 'bg-amber-600 text-white') }}">
                                    {{ $type }}
                                </span>
                            </div>
                        </div>

                        <div class="text-sm text-gray-200 space-y-1">
                            <p><strong class="text-gray-400">Location:</strong> {{ $locationText }}</p>
                            <p><strong class="text-gray-400">Details:</strong> {{ $detailsText }}</p>
                        </div>

                        @if(count($mediaUrls) > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                                @foreach($mediaUrls as $url)
                                    @php $lower = strtolower(parse_url($url, PHP_URL_PATH) ?? $url); @endphp
                                    <div class="rounded-lg overflow-hidden bg-black border border-white/10 h-28">
                                        @if(\Illuminate\Support\Str::endsWith($lower, ['.mp4', '.mov', '.webm']))
                                            <video controls class="w-full h-full object-cover">
                                                <source src="{{ $url }}">
                                            </video>
                                        @else
                                            <img src="{{ $url }}" alt="Report Media" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <div class="pt-2 flex items-center justify-between gap-3 flex-wrap border-t border-white/5">
                            <span class="text-xs text-gray-400">
                                Status: <strong class="text-gray-200">{{ $workflowStatus }}</strong>
                            </span>
                            <button type="button" onclick='openAdminReportModal(@json($detailPayload))' class="px-3.5 py-1.5 rounded-lg bg-red-700 hover:bg-red-600 text-white text-xs font-bold transition cursor-pointer">
                                View More Details
                            </button>
                        </div>
                    </div>
                @empty
                    <div id="adminReportsEmpty" class="text-center py-8 text-gray-300 text-sm">
                        No resident safety reports found in the database yet.
                    </div>
                @endforelse
            </div>

            <div id="adminReportsFilterEmpty" class="hidden text-center py-6 text-gray-300 text-sm">
                No matching submissions for the selected filter.
            </div>

            @if(method_exists($reports, 'links'))
                <div class="pt-3">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </main>

    <!-- View More Details Modal -->
    <div id="adminReportModal" onclick="closeAdminModalOnBackdrop(event)" class="fixed inset-0 bg-black/75 hidden items-center justify-center p-4" style="z-index: 9999;">
        <div class="bg-gray-900 border border-white/15 rounded-2xl max-w-2xl w-full max-h-[88vh] overflow-y-auto shadow-2xl">
            <div class="bg-red-900 px-6 py-4 flex items-center justify-between border-b border-white/10">
                <h3 id="adminModalTitle" class="text-base font-bold text-white">Report Details</h3>
                <button type="button" onclick="closeAdminReportModal()" class="w-8 h-8 rounded-full bg-black/30 hover:bg-black/50 text-white flex items-center justify-center cursor-pointer">
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Report Type</div>
                        <div id="adminModalType" class="font-semibold text-white mt-1">—</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Workflow Status</div>
                        <div id="adminModalStatus" class="font-semibold text-white mt-1">—</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Resident ID</div>
                        <div id="adminModalResident" class="font-semibold text-white mt-1">—</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Location</div>
                        <div id="adminModalLocation" class="font-semibold text-white mt-1">—</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Submitted (Asia/Manila)</div>
                        <div id="adminModalSubmitted" class="font-semibold text-white mt-1">—</div>
                    </div>
                    <div class="bg-white/5 border border-white/10 rounded-lg p-3">
                        <div class="text-xs uppercase text-amber-300 font-bold">Last Updated</div>
                        <div id="adminModalUpdated" class="font-semibold text-white mt-1">—</div>
                    </div>
                </div>

                <div>
                    <div class="text-xs uppercase text-amber-300 font-bold mb-1.5">Full Details</div>
                    <div id="adminModalDetails" class="bg-black/40 border border-white/10 rounded-lg p-3.5 text-sm text-gray-100 break-words">—</div>
                </div>

                <div>
                    <div class="text-xs uppercase text-amber-300 font-bold mb-2">Attached Media</div>
                    <div id="adminModalMedia" class="grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function filterAdminReports() {
            const selectEl = document.getElementById('adminReportFilter');
            if (!selectEl) return;

            const filter = selectEl.value.toUpperCase();
            const items = document.querySelectorAll('#adminReportsList .admin-report-item');
            let visibleCount = 0;

            items.forEach(item => {
                const itemType = (item.getAttribute('data-type') || '').toUpperCase();
                const matches =
                    filter === 'ALL' ||
                    itemType === filter ||
                    (filter === 'PENDING' && !['SAFE', 'HELP'].includes(itemType));

                item.style.setProperty('display', matches ? '' : 'none', 'important');
                if (matches) visibleCount++;
            });

            const countEl = document.getElementById('adminReportsCount');
            if (countEl) {
                countEl.textContent = visibleCount;
            }

            const filterEmptyEl = document.getElementById('adminReportsFilterEmpty');
            if (filterEmptyEl && items.length > 0) {
                filterEmptyEl.classList.toggle('hidden', visibleCount > 0);
            }
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function openAdminReportModal(data) {
            document.getElementById('adminModalTitle').textContent = `${data.code} — Full Report Details`;
            document.getElementById('adminModalType').textContent = data.type;
            document.getElementById('adminModalStatus').textContent = data.status;
            document.getElementById('adminModalResident').textContent = data.resident_id;
            document.getElementById('adminModalLocation').textContent = data.location;
            document.getElementById('adminModalSubmitted').textContent = data.submitted_at;
            document.getElementById('adminModalUpdated').textContent = data.updated_at;
            document.getElementById('adminModalDetails').textContent = data.details;

            const mediaContainer = document.getElementById('adminModalMedia');
            mediaContainer.innerHTML = '';

            if (Array.isArray(data.media) && data.media.length > 0) {
                data.media.forEach(url => {
                    const cleanUrl = String(url);
                    const isVideo = /\.(mp4|mov|webm)(\?.*)?$/i.test(cleanUrl);
                    const box = document.createElement('div');
                    box.className = 'rounded-lg overflow-hidden bg-black border border-white/10 h-44';
                    box.innerHTML = isVideo
                        ? `<video controls class="w-full h-full object-cover"><source src="${escapeHtml(cleanUrl)}"></video>`
                        : `<img src="${escapeHtml(cleanUrl)}" alt="Report Attachment" class="w-full h-full object-cover">`;
                    mediaContainer.appendChild(box);
                });
            } else {
                mediaContainer.innerHTML = `<p class="text-xs text-gray-400 col-span-2">No media attached to this report.</p>`;
            }

            const modal = document.getElementById('adminReportModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeAdminReportModal() {
            const modal = document.getElementById('adminReportModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function closeAdminModalOnBackdrop(event) {
            if (event.target.id === 'adminReportModal') {
                closeAdminReportModal();
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const selectEl = document.getElementById('adminReportFilter');
            if (selectEl) {
                selectEl.addEventListener('change', filterAdminReports);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAdminReportModal();
            }
        });
    </script>
</body>
</html>