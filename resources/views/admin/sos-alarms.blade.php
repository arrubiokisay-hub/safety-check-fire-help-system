<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

    @php
        $hasDbAlarms = isset($alarms) && $alarms->count() > 0;
        $latestAlarm = $hasDbAlarms ? $alarms->first() : null;

        $badgeMap = [
            'Pending'              => 'bg-amber-500 text-black',
            'Pending Verification' => 'bg-amber-500 text-black',
            'Confirmed Emergency'  => 'bg-rose-700 text-white',
            'Dispatched'           => 'bg-purple-600 text-white',
            'On-Scene'             => 'bg-sky-600 text-white',
            'On Scene'             => 'bg-sky-600 text-white',
            'On-Going'             => 'bg-indigo-600 text-white',
            'Under Investigation'  => 'bg-orange-600 text-white',
            'Resolved'             => 'bg-emerald-600 text-white',
            'False Alarm'          => 'bg-gray-600 text-white',
        ];
    @endphp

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
                    <svg style="width: 20px; height: 20px; flex-shrink: 0;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content" style="background-image: linear-gradient(rgba(120, 20, 20, 0.15), rgba(80, 10, 10, 0.25)), url('{{ asset('images/bg.jpg') }}');">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @if($latestAlarm)
                <div id="sosCallNotificationCard" data-alarm-id="{{ $latestAlarm->id }}" data-url="{{ route('admin.sos-alarms.action', $latestAlarm->id) }}" class="bg-black/60 backdrop-blur-md border border-red-500/40 rounded-xl p-4 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-red-400 font-bold text-sm mb-2">
                            <span>🚨 SOS ALARM RECEIVED</span>
                            <span id="callStatusBadge" class="text-[11px] px-2 py-0.5 rounded bg-red-500/20 text-red-300">Incoming</span>
                        </div>
                        <div class="text-xs space-y-1 text-gray-300">
                            <p><strong>Caller:</strong> {{ optional($latestAlarm->user)->name ?? 'Resident' }}</p>
                            <p><strong>Contact No. :</strong> {{ optional($latestAlarm->user)->phone ?? optional($latestAlarm->user)->contact_number ?? 'N/A' }}</p>
                            <p><strong>Location:</strong> {{ optional($latestAlarm->user)->address ?? 'Barangay Canlanipa, Surigao City' }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex justify-end gap-2">
                        <button type="button" id="endCallBtn" class="hidden bg-rose-700 hover:bg-rose-600 text-white text-xs font-bold px-3 py-1.5 rounded shadow transition cursor-pointer">End Call</button>
                        <button type="button" id="answerCallBtn" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-4 py-1.5 rounded shadow transition cursor-pointer">Answer</button>
                    </div>
                </div>
            @else
                <div class="bg-black/60 backdrop-blur-md border border-white/10 rounded-xl p-4 shadow-xl flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-gray-300 font-bold text-sm mb-2">
                            <span>📡 SOS DISPATCH MONITOR</span>
                            <span class="text-[11px] px-2 py-0.5 rounded bg-white/10 text-gray-300">Standby</span>
                        </div>
                        <p class="text-xs text-gray-400">No active SOS calls received in the database yet.</p>
                    </div>
                </div>
            @endif

            <div class="hidden md:block"></div>

            <div class="bg-black/60 backdrop-blur-md border border-white/10 rounded-xl p-2 shadow-xl overflow-hidden relative h-36">
                <div id="interactive-map"></div>
            </div>

        </div>

        <div class="bg-black/50 backdrop-blur-md border border-white/10 rounded-xl p-6 shadow-xl flex-grow flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold tracking-wide text-gray-200 uppercase">
                    SOS Alarm Queue ({{ $hasDbAlarms ? $alarms->total() : 0 }})
                </h2>
                <span id="queueFeedback" class="text-xs text-emerald-400 font-semibold hidden"></span>
            </div>

            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left glass-table" id="sosQueueTable">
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
                        @forelse($alarms as $alarm)
                            @php
                                $status = $alarm->status ?? 'Pending Verification';
                                $alarmType = $alarm->details ? \Illuminate\Support\Str::limit($alarm->details, 40) : 'Fire Assistance';
                                $location = optional($alarm->user)->address ?: 'Barangay Canlanipa, Surigao City';
                                $badgeColor = $badgeMap[$status] ?? 'bg-amber-500 text-black';
                                $actionLabel = match($status) {
                                    'Resolved' => 'View Report',
                                    'False Alarm' => 'Log & Close',
                                    'On-Scene', 'On Scene', 'On-Going', 'Under Investigation' => 'Update',
                                    'Confirmed Emergency', 'Dispatched' => 'Dispatch',
                                    default => 'Verify'
                                };
                                $actionKey = match($status) {
                                    'Resolved' => 'view-report',
                                    'False Alarm' => 'close-alarm',
                                    'On-Scene', 'On Scene', 'On-Going', 'Under Investigation' => 'update',
                                    'Confirmed Emergency', 'Dispatched' => 'dispatch',
                                    default => 'verify'
                                };
                            @endphp
                            <tr data-row-id="{{ $alarm->id }}">
                                <td class="font-semibold">SOS - {{ str_pad($alarm->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $alarmType }}</td>
                                <td>{{ $location }}</td>
                                <td>{{ $alarm->created_at ? $alarm->created_at->format('m/d/Y [h:i A]') : 'N/A' }}</td>
                                <td>
                                    <span class="status-badge px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block {{ $badgeColor }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button
                                        type="button"
                                        class="alarm-action-btn bg-gray-700 hover:bg-gray-600 border border-white/20 px-4 py-1.5 rounded-full text-xs font-bold text-white transition inline-block shadow cursor-pointer"
                                        data-action="{{ $actionKey }}"
                                        data-label="{{ $actionLabel }}"
                                        data-alarm-id="SOS - {{ str_pad($alarm->id, 4, '0', STR_PAD_LEFT) }}"
                                        data-raw-id="{{ $alarm->id }}"
                                        data-alarm-type="{{ $alarmType }}"
                                        data-location="{{ $location }}"
                                        data-details="{{ $alarm->details ?? '' }}"
                                        data-status="{{ $status }}"
                                        data-url="{{ route('admin.sos-alarms.action', $alarm->id) }}"
                                        data-lat="9.7898"
                                        data-lng="125.4999"
                                    >
                                        {{ $actionLabel }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-gray-400 py-10">
                                    No SOS alarm records found in the database yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($hasDbAlarms && method_exists($alarms, 'links'))
                <div class="mt-4">
                    {{ $alarms->links() }}
                </div>
            @endif
        </div>

    </main>

    <!-- End Call Status Modal -->
    <div id="endCallModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-slate-900 border border-white/15 rounded-xl max-w-sm w-full p-6 shadow-2xl text-white">
            <div class="flex items-center justify-between border-b border-white/10 pb-3 mb-4">
                <h3 class="text-base font-bold">Call Ended — Set Status</h3>
                <button type="button" id="closeEndCallModalBtn" class="text-gray-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
            </div>
            <p class="text-xs text-gray-300 mb-3">Choose what status to record for this SOS alarm after ending the call:</p>
            <select id="endCallStatusSelect" class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white mb-4">
                <option value="Resolved">Resolved</option>
                <option value="On-Going">On-Going</option>
                <option value="Under Investigation">Under Investigation</option>
            </select>
            <div class="flex justify-end gap-2">
                <button type="button" id="cancelEndCallModalBtn" class="px-4 py-1.5 rounded-full text-xs font-bold bg-gray-700 hover:bg-gray-600 text-white transition cursor-pointer">Cancel</button>
                <button type="button" id="confirmEndCallBtn" class="px-4 py-1.5 rounded-full text-xs font-bold bg-rose-700 hover:bg-rose-600 text-white transition cursor-pointer">Save & Dismiss</button>
            </div>
        </div>
    </div>

    <div id="alarmActionModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
        <div class="bg-slate-900 border border-white/15 rounded-xl max-w-md w-full p-6 shadow-2xl text-white">
            <div class="flex items-center justify-between border-b border-white/10 pb-3 mb-4">
                <h3 id="modalTitle" class="text-base font-bold">Alarm Action</h3>
                <button type="button" id="closeModalBtn" class="text-gray-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
            </div>

            <form id="alarmActionForm" method="POST" action="">
                @csrf

                <div class="text-xs text-gray-300 space-y-1 bg-white/5 rounded-lg p-3 mb-4">
                    <p><strong>Alarm ID:</strong> <span id="modalAlarmId"></span></p>
                    <p><strong>Type / Details:</strong> <span id="modalAlarmType"></span></p>
                    <p><strong>Location:</strong> <span id="modalAlarmLocation"></span></p>
                    <p><strong>Current Status:</strong> <span id="modalCurrentStatus"></span></p>
                </div>

                <div id="modalDynamicFields" class="space-y-3 mb-5"></div>

                <div class="flex justify-end gap-2">
                    <button type="button" id="cancelModalBtn" class="px-4 py-1.5 rounded-full text-xs font-bold bg-gray-700 hover:bg-gray-600 text-white transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" id="modalSubmitBtn" class="px-4 py-1.5 rounded-full text-xs font-bold bg-rose-700 hover:bg-rose-600 text-white transition cursor-pointer">
                        Confirm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const surigaoCoord = [9.7898, 125.4999];
            const map = L.map('interactive-map', { zoomControl: false }).setView(surigaoCoord, 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            const marker = L.marker(surigaoCoord).addTo(map)
                .bindPopup('<b>Active SOS Dispatch</b><br>Surigao City Hub')
                .openPopup();

            const answerBtn = document.getElementById('answerCallBtn');
            const endCallBtn = document.getElementById('endCallBtn');
            const callStatusBadge = document.getElementById('callStatusBadge');
            const notificationCard = document.getElementById('sosCallNotificationCard');
            const endCallModal = document.getElementById('endCallModal');
            const endCallStatusSelect = document.getElementById('endCallStatusSelect');
            const confirmEndCallBtn = document.getElementById('confirmEndCallBtn');
            const queueFeedback = document.getElementById('queueFeedback');

            const statusStyles = {
                'Pending': 'bg-amber-500 text-black',
                'Pending Verification': 'bg-amber-500 text-black',
                'Confirmed Emergency': 'bg-rose-700 text-white',
                'Dispatched': 'bg-purple-600 text-white',
                'On-Scene': 'bg-sky-600 text-white',
                'On Scene': 'bg-sky-600 text-white',
                'On-Going': 'bg-indigo-600 text-white',
                'Under Investigation': 'bg-orange-600 text-white',
                'Resolved': 'bg-emerald-600 text-white',
                'False Alarm': 'bg-gray-600 text-white',
            };

            const closeEndCallModal = () => {
                endCallModal.classList.add('hidden');
                endCallModal.classList.remove('flex');
            };

            document.getElementById('closeEndCallModalBtn').addEventListener('click', closeEndCallModal);
            document.getElementById('cancelEndCallModalBtn').addEventListener('click', closeEndCallModal);
            endCallModal.addEventListener('click', (e) => { if (e.target === endCallModal) closeEndCallModal(); });

            if (answerBtn) {
                answerBtn.addEventListener('click', function () {
                    const canlanipaCoord = [9.7765, 125.5050];
                    map.setView(canlanipaCoord, 15);
                    marker.setLatLng(canlanipaCoord)
                        .bindPopup('<b>SOS Call Connected</b><br>Active Caller Location')
                        .openPopup();

                    answerBtn.textContent = 'Connected';
                    answerBtn.disabled = true;
                    answerBtn.classList.remove('bg-emerald-600', 'hover:bg-emerald-500');
                    answerBtn.classList.add('bg-sky-600');

                    callStatusBadge.textContent = 'Live Call';
                    callStatusBadge.className = 'text-[11px] px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300';
                    endCallBtn.classList.remove('hidden');
                });
            }

            if (endCallBtn) {
                endCallBtn.addEventListener('click', function () {
                    endCallModal.classList.remove('hidden');
                    endCallModal.classList.add('flex');
                });
            }

            if (confirmEndCallBtn && notificationCard) {
                confirmEndCallBtn.addEventListener('click', async function () {
                    const selectedStatus = endCallStatusSelect.value;
                    const alarmId = notificationCard.dataset.alarmId;
                    const actionUrl = notificationCard.dataset.url;

                    if (actionUrl) {
                        const body = new URLSearchParams({ status: selectedStatus });
                        const res = await fetch(actionUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json',
                                'Content-Type': 'application/x-www-form-urlencoded'
                            },
                            body: body.toString()
                        });
                        if (!res.ok) {
                            const errText = await res.text();
                            let errMsg = `HTTP ${res.status}`;
                            try {
                                const parsed = JSON.parse(errText);
                                errMsg = parsed.message || errMsg;
                            } catch (_) {
                                if (errText) errMsg += `: ${errText.slice(0, 160)}`;
                            }
                            alert(`Failed to save call status: ${errMsg}`);
                            return;
                        }
                    }

                    const row = document.querySelector(`tr[data-row-id="${alarmId}"]`);
                    if (row) {
                        const badge = row.querySelector('.status-badge');
                        if (badge) {
                            badge.textContent = selectedStatus;
                            badge.className = `status-badge px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block ${statusStyles[selectedStatus] || 'bg-amber-500 text-black'}`;
                        }
                        const btn = row.querySelector('.alarm-action-btn');
                        if (btn) {
                            btn.dataset.status = selectedStatus;
                            if (selectedStatus === 'Resolved') {
                                btn.dataset.action = 'view-report';
                                btn.dataset.label = 'View Report';
                                btn.textContent = 'View Report';
                            } else {
                                btn.dataset.action = 'update';
                                btn.dataset.label = 'Update';
                                btn.textContent = 'Update';
                            }
                        }
                    }

                    notificationCard.remove();
                    closeEndCallModal();
                    queueFeedback.textContent = `Call ended — Alarm marked as "${selectedStatus}".`;
                    queueFeedback.classList.remove('hidden');
                });
            }

            const modal = document.getElementById('alarmActionModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalAlarmId = document.getElementById('modalAlarmId');
            const modalAlarmType = document.getElementById('modalAlarmType');
            const modalAlarmLocation = document.getElementById('modalAlarmLocation');
            const modalCurrentStatus = document.getElementById('modalCurrentStatus');
            const modalDynamicFields = document.getElementById('modalDynamicFields');
            const modalSubmitBtn = document.getElementById('modalSubmitBtn');
            const form = document.getElementById('alarmActionForm');

            let activeButton = null;
            let activeAction = null;

            const closeModal = () => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                activeButton = null;
                activeAction = null;
            };

            document.getElementById('closeModalBtn').addEventListener('click', closeModal);
            document.getElementById('cancelModalBtn').addEventListener('click', closeModal);
            modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });

            document.querySelectorAll('.alarm-action-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    activeButton = this;
                    activeAction = this.dataset.action;

                    const label = this.dataset.label;
                    const lat = parseFloat(this.dataset.lat);
                    const lng = parseFloat(this.dataset.lng);

                    modalTitle.textContent = `${label} — ${this.dataset.alarmId}`;
                    modalAlarmId.textContent = this.dataset.alarmId;
                    modalAlarmType.textContent = this.dataset.alarmType;
                    modalAlarmLocation.textContent = this.dataset.location;
                    modalCurrentStatus.textContent = this.dataset.status;
                    modalSubmitBtn.textContent = activeAction === 'view-report' ? 'Close' : label;
                    form.action = this.dataset.url || '';

                    if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                        map.setView([lat, lng], 15);
                        marker.setLatLng([lat, lng])
                            .bindPopup(`<b>${this.dataset.alarmId}</b><br>${this.dataset.location}`)
                            .openPopup();
                    }

                    if (activeAction === 'verify') {
                        modalDynamicFields.innerHTML = `
                            <label class="block text-xs font-semibold text-gray-300">Verification Result</label>
                            <select id="nextStatusSelect" name="status" class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white">
                                <option value="Confirmed Emergency">Confirmed Emergency</option>
                                <option value="False Alarm">False Alarm</option>
                            </select>
                            <textarea name="notes" rows="2" placeholder="Verification notes..." class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white"></textarea>
                        `;
                    } else if (activeAction === 'dispatch') {
                        modalDynamicFields.innerHTML = `
                            <label class="block text-xs font-semibold text-gray-300">Assign Responding Unit</label>
                            <select id="dispatchUnitSelect" name="unit_id" class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white">
                                <option value="Engine 1">Fire Truck - Engine 1</option>
                                <option value="Engine 2">Fire Truck - Engine 2</option>
                                <option value="Rescue 1">Rescue / EMS Unit 1</option>
                            </select>
                        `;
                    } else if (activeAction === 'update') {
                        modalDynamicFields.innerHTML = `
                            <label class="block text-xs font-semibold text-gray-300">Scene Status</label>
                            <select id="nextStatusSelect" name="status" class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white">
                                <option value="On-Scene">On-Scene (In Progress)</option>
                                <option value="On-Going">On-Going</option>
                                <option value="Under Investigation">Under Investigation</option>
                                <option value="Resolved">Resolved</option>
                            </select>
                            <textarea name="remarks" rows="2" placeholder="Situation update..." class="w-full rounded-lg bg-slate-800 border border-white/15 px-3 py-2 text-xs text-white"></textarea>
                        `;
                    } else {
                        modalDynamicFields.innerHTML = `
                            <p class="text-xs text-gray-300">Summary for <strong>${this.dataset.alarmId}</strong> — ${this.dataset.details || this.dataset.alarmType} at <strong>${this.dataset.location}</strong> (Status: <strong>${this.dataset.status}</strong>).</p>
                        `;
                    }

                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!activeButton) return;

                if (activeAction === 'view-report') {
                    closeModal();
                    return;
                }

                const formData = new FormData(form);
                const statusSelect = form.querySelector('#nextStatusSelect');
                const unitSelect = form.querySelector('#dispatchUnitSelect');

                let nextStatus = activeButton.dataset.status;
                let nextLabel = activeButton.dataset.label;
                let nextAction = activeAction;

                if (activeAction === 'verify' && statusSelect) {
                    nextStatus = statusSelect.value;
                    if (nextStatus === 'Confirmed Emergency') {
                        nextLabel = 'Dispatch';
                        nextAction = 'dispatch';
                    } else {
                        nextLabel = 'Log & Close';
                        nextAction = 'close-alarm';
                    }
                } else if (activeAction === 'dispatch') {
                    nextStatus = 'Dispatched';
                    nextLabel = 'Update';
                    nextAction = 'update';
                } else if (activeAction === 'update' && statusSelect) {
                    nextStatus = statusSelect.value;
                    if (nextStatus === 'Resolved') {
                        nextLabel = 'View Report';
                        nextAction = 'view-report';
                    }
                } else if (activeAction === 'close-alarm') {
                    nextStatus = 'False Alarm';
                    nextLabel = 'View Report';
                    nextAction = 'view-report';
                }

                if (form.action) {
                    const body = new URLSearchParams();
                    for (const [key, value] of formData.entries()) {
                        body.append(key, value);
                    }
                    if (!body.has('status') && nextStatus) {
                        body.append('status', nextStatus);
                    }

                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: body.toString()
                    });

                    if (!res.ok) {
                        const errText = await res.text();
                        let errMsg = `HTTP ${res.status}`;
                        try {
                            const parsed = JSON.parse(errText);
                            errMsg = parsed.message || errMsg;
                        } catch (_) {
                            if (errText) errMsg += `: ${errText.slice(0, 160)}`;
                        }
                        alert(`Failed to update alarm: ${errMsg}`);
                        return;
                    }
                }

                const row = activeButton.closest('tr');
                if (row) {
                    const badge = row.querySelector('.status-badge');
                    if (badge) {
                        badge.textContent = nextStatus;
                        badge.className = `status-badge px-3 py-1 rounded-full text-xs font-bold shadow-sm inline-block ${statusStyles[nextStatus] || 'bg-amber-500 text-black'}`;
                    }
                }

                activeButton.dataset.status = nextStatus;
                activeButton.dataset.action = nextAction;
                activeButton.dataset.label = nextLabel;
                activeButton.textContent = nextLabel;

                queueFeedback.textContent = `${activeButton.dataset.alarmId} updated to "${nextStatus}"${unitSelect ? ` (${unitSelect.value})` : ''}.`;
                queueFeedback.classList.remove('hidden');
                closeModal();
            });
        });
    </script>
</body>
</html>