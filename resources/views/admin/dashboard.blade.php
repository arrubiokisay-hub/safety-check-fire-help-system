<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BFP Admin Panel — Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bfp: {
                            darkred: '#992222',
                            red: '#B91C1C',
                            lightred: '#DC2626',
                            dark: '#262626',
                            gray: '#D1D5DB',
                            green: '#22C55E',
                            blue: '#3B82F6',
                            card: '#E5E7EB',
                        }
                    },
                    fontFamily: {
                        sans: ['Arial', 'Inter', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style type="text/tailwindcss">
        @layer utilities {
            .sidebar-link {
                @apply flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 text-white text-[13px] font-bold no-underline;
            }
            .sidebar-link:hover {
                background-color: rgba(153, 27, 27, 0.8);
            }
            .sidebar-link.active {
                background-color: #b91c1c;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            }
            .stat-card {
                @apply rounded-lg p-4 text-center shadow-md;
            }
            .btn-alert {
                @apply w-full flex items-center justify-center gap-2 py-3 rounded-md font-medium transition-all;
            }
        }
    </style>

    <style>
        body {
            background: linear-gradient(rgba(120, 20, 20, 0.15), rgba(80, 10, 10, 0.25)),
                        url('{{ asset('images/bg.jpg') }}') center/cover no-repeat fixed;
            font-family: Arial, sans-serif;
        }
        #incident-map {
            height: 340px;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body class="text-white min-h-screen">
    <div class="flex min-h-screen">

        <aside style="width: 260px; background-color: #992222; box-shadow: 4px 0 10px rgba(0,0,0,0.3);" class="min-h-screen flex flex-col justify-between py-[25px] shrink-0 relative z-[100] text-white">
            <div>
                <div class="text-center px-5 pb-5 border-b border-white/15 mb-[15px]">
                    <div style="width: 70px; height: 70px; margin: 0 auto 12px; border-radius: 50%; overflow: hidden; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; border: 2px solid rgba(255,255,255,0.3);">
                        <img src="{{ asset('images/logo.png') }}" alt="BFP Logo" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <h1 class="text-[16px] font-bold tracking-[1px]">ADMIN PANEL</h1>
                </div>

                <nav class="px-3 flex flex-col gap-[6px]">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Dashboard
                    </a>
                    <a href="{{ route('admin.incident-log') }}" class="sidebar-link {{ request()->routeIs('admin.incident-log') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Incident Log
                    </a>
                    <a href="{{ route('admin.personnel-status') }}" class="sidebar-link {{ request()->routeIs('admin.personnel-status') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Personnel Status
                    </a>
                    <a href="{{ route('admin.resident-management') }}" class="sidebar-link {{ request()->routeIs('admin.resident-management') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Resident Management
                    </a>
                    <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Reports
                    </a>
                    <a href="{{ route('admin.sos-alarms') }}" class="sidebar-link {{ request()->routeIs('admin.sos-alarms') ? 'active' : '' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        SOS Alarm
                    </a>
                </nav>
            </div>

            <div class="px-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background: none; border: none;" class="flex items-center gap-3 px-4 py-3 text-[14px] font-bold text-white cursor-pointer w-full rounded-lg transition hover:bg-[#991b1b]/80 text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 p-6 overflow-y-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                <div class="bg-bfp-card/95 text-gray-900 rounded-lg p-5 shadow-lg flex items-center gap-4">
                    <img src="{{ asset('images/logo.png') }}" alt="BFP Seal" class="w-16 h-16 object-contain flex-shrink-0">
                    <div>
                        <p class="text-xs font-bold text-gray-700 tracking-wider">SURIGAO (CARAGA REGION)</p>
                        <h2 class="text-base font-bold text-gray-900">Caraga Region, Philippines</h2>
                        <p class="mt-1 text-xs font-bold text-gray-800">BFP Dispatch Link:
                            <span class="text-bfp-green font-bold">ACTIVE</span>
                        </p>
                    </div>
                </div>

                <div class="bg-bfp-card/95 text-gray-900 rounded-lg p-5 shadow-lg md:col-span-2">
                    <h3 class="font-bold text-sm tracking-wider uppercase text-gray-800 mb-3">EMERGENCY BROADCAST</h3>
                    <div class="space-y-3">
                        <button type="button" onclick="openBroadcastModal('push')" class="btn-alert bg-bfp-red text-white hover:bg-bfp-lightred cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            Broadcast Alert (Push Notification)
                        </button>
                        <button type="button" onclick="openBroadcastModal('sms')" class="btn-alert bg-bfp-red text-white hover:bg-bfp-lightred cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            Push SMS Blast
                        </button>
                        <p id="broadcastFeedback" class="hidden text-xs font-bold text-emerald-700 pt-1"></p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
                <div class="lg:col-span-2 bg-bfp-card/95 text-gray-900 rounded-lg p-5 shadow-lg">
                    <h3 class="font-bold text-sm tracking-wider uppercase text-gray-800 mb-3">Active Incidents Map</h3>
                    <div id="incident-map" class="w-full"></div>
                    <button type="button" onclick="openHydrantModal()" class="mt-3 w-full bg-bfp-red text-white py-2.5 rounded-md font-bold hover:bg-bfp-lightred transition shadow cursor-pointer">
                        View Map & Hydrants
                    </button>
                </div>

                <div class="bg-bfp-card/95 text-gray-900 rounded-lg p-5 shadow-lg flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sm tracking-wider uppercase text-gray-800 mb-3">Resident Safety Status</h3>
                        <div class="flex gap-4 mb-3 text-xs font-semibold text-gray-700">
                            <div class="flex items-center gap-1.5">
                                <div class="w-3 h-3 bg-bfp-blue rounded"></div>
                                <span>Safety Check Submissions</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="w-3 h-3 bg-bfp-red rounded"></div>
                                <span>Fire-Help Requests</span>
                            </div>
                        </div>
                        <div>
                            <canvas id="safetyChart" height="150"></canvas>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2.5 mt-4">
                        <div class="stat-card bg-emerald-700 text-white">
                            <p class="text-base font-bold">{{ $totalSafeResidents ?? 1234 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Total Safe Residents</p>
                        </div>
                        <div class="stat-card bg-red-700 text-white">
                            <p class="text-base font-bold">{{ $activeFires ?? 1 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Active Fires</p>
                        </div>
                        <div class="stat-card bg-red-700 text-white">
                            <p class="text-base font-bold">{{ $totalAlertsReceived ?? 1234 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Total Alerts Received</p>
                        </div>
                        <div class="stat-card bg-red-700 text-white">
                            <p class="text-base font-bold">{{ $pendingHelpRequests ?? 0 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Pending Help Requests</p>
                        </div>
                        <div class="stat-card bg-emerald-700 text-white">
                            <p class="text-base font-bold">{{ $dispatchCenterOnline ?? 10 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Dispatch Center Online</p>
                        </div>
                        <div class="stat-card bg-slate-700 text-white">
                            <p class="text-base font-bold">{{ $helpCallQueue ?? 0 }}</p>
                            <p class="text-[10px] uppercase font-bold mt-1">Help Call Queue</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="broadcastModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70 backdrop-blur-sm hidden p-4">
        <div class="bg-gray-200 text-gray-900 rounded-xl w-full max-w-md overflow-hidden shadow-2xl border border-gray-400">
            <div class="px-6 py-4 bg-bfp-darkred text-white flex items-center justify-between">
                <h3 id="broadcastModalTitle" class="text-base font-bold">Send Emergency Broadcast</h3>
                <button type="button" onclick="closeBroadcastModal()" class="text-white/80 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
            </div>

            <form id="broadcastForm" class="p-6 space-y-4">
                <input type="hidden" id="broadcastChannel" name="channel" value="push">

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Target Area</label>
                    <input type="text" id="broadcastArea" name="area" value="Barangay Canlanipa, Surigao City" class="w-full rounded-lg border border-gray-400 bg-white px-3 py-2 text-sm text-gray-900">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-700 mb-1">Alert Message</label>
                    <textarea id="broadcastMessage" name="message" rows="3" required placeholder="Enter emergency instructions for residents..." class="w-full rounded-lg border border-gray-400 bg-white px-3 py-2 text-sm text-gray-900"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeBroadcastModal()" class="px-4 py-2 rounded-lg bg-gray-400 hover:bg-gray-500 text-gray-900 text-xs font-bold cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-lg bg-bfp-red hover:bg-bfp-lightred text-white text-xs font-bold cursor-pointer">
                        Send Now
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="hydrantModal" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/70 backdrop-blur-sm hidden">
        <div class="bg-gray-200 text-gray-900 rounded-xl w-[650px] max-w-[95vw] overflow-hidden shadow-2xl border border-gray-400">
            <div class="px-6 py-4 bg-gray-300 border-b border-gray-400">
                <h3 class="text-lg font-bold text-gray-900">Active Incident Map and Hydrants</h3>
                <p class="text-xs text-gray-600">Public Market, Surigao City</p>
            </div>

            <div class="p-4">
                <div id="modal-hydrant-map" style="width: 100%; height: 300px; border-radius: 0.5rem;" class="shadow-inner"></div>
            </div>

            <div class="px-6 py-4 bg-gray-200 border-t border-gray-400 flex items-center justify-between">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-700">
                    <span class="w-3 h-3 bg-red-600 rounded-full inline-block animate-pulse"></span>
                    Select Hydrant for Dispatch
                </div>
                <button type="button" onclick="closeHydrantModal()" class="px-6 py-2 bg-bfp-red text-white text-xs font-bold rounded-lg hover:bg-bfp-lightred transition shadow cursor-pointer">
                    Back
                </button>
            </div>
        </div>
    </div>

    <script>
        let modalMap = null;

        document.addEventListener("DOMContentLoaded", function() {
            const map = L.map('incident-map').setView([9.7897, 125.5037], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            L.marker([9.7897, 125.5037]).addTo(map)
                .bindPopup('<b>BFP Surigao Dispatch Center</b><br />Status: Active')
                .openPopup();

            const ctx = document.getElementById('safetyChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']) !!},
                    datasets: [
                        {
                            label: 'Safety Check Submissions',
                            data: {!! json_encode($safetySubmissions ?? [50, 53, 33, 60, 67]) !!},
                            backgroundColor: '#3B82F6',
                            borderRadius: 3
                        },
                        {
                            label: 'Fire-Help Requests',
                            data: {!! json_encode($fireHelpRequests ?? [15, 15, 15, 15, 20]) !!},
                            backgroundColor: '#B91C1C',
                            borderRadius: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0, font: { size: 9 } } },
                        x: { ticks: { font: { size: 9 } } }
                    }
                }
            });

            document.getElementById('broadcastForm').addEventListener('submit', async function (e) {
                e.preventDefault();

                const payload = {
                    channel: document.getElementById('broadcastChannel').value,
                    area: document.getElementById('broadcastArea').value,
                    message: document.getElementById('broadcastMessage').value
                };

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}';

                const res = await fetch("{{ route('admin.dashboard.broadcast') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json().catch(() => ({}));
                if (!res.ok || !data.success) {
                    alert(data.message || 'Could not send broadcast.');
                    return;
                }

                const feedback = document.getElementById('broadcastFeedback');
                feedback.textContent = data.message;
                feedback.classList.remove('hidden');
                closeBroadcastModal();
            });
        });

        function openBroadcastModal(channel) {
            document.getElementById('broadcastChannel').value = channel;
            document.getElementById('broadcastModalTitle').textContent =
                channel === 'sms' ? 'Send Push SMS Blast' : 'Send Broadcast Alert (Push Notification)';
            document.getElementById('broadcastMessage').value = '';
            document.getElementById('broadcastModal').classList.remove('hidden');
        }

        function closeBroadcastModal() {
            document.getElementById('broadcastModal').classList.add('hidden');
        }

        function openHydrantModal() {
            const modal = document.getElementById('hydrantModal');
            modal.classList.remove('hidden');

            setTimeout(() => {
                if (!modalMap) {
                    modalMap = L.map('modal-hydrant-map').setView([9.7897, 125.5037], 14);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,
                        attribution: '&copy; OpenStreetMap'
                    }).addTo(modalMap);

                    L.marker([9.7897, 125.5037]).addTo(modalMap)
                        .bindPopup('<b>Active Incident</b><br/>Public Market, Surigao City')
                        .openPopup();

                    L.marker([9.7920, 125.5050]).addTo(modalMap)
                        .bindPopup('<b>Available Hydrant</b><br/>Line Pressure: Optimal');

                    L.marker([9.7870, 125.4980]).addTo(modalMap)
                        .bindPopup('<b>Hydrant Out of Service</b>');
                }

                modalMap.invalidateSize();
            }, 150);
        }

        function closeHydrantModal() {
            document.getElementById('hydrantModal').classList.add('hidden');
        }
    </script>
</body>
</html>