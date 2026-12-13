<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Resident Safety Hub — Fire-Help Request System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background-image: url('{{ asset('images/bg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
            color: white;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 0;
            pointer-events: none;
        }

        .sidebar {
            width: 280px;
            background: #d1d1d1;
            color: #111111;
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
            color: #111111;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            border-bottom: 1px solid #c5baba;
            width: 100%;
        }

        .sidebar-logo {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            overflow: hidden;
            background: #e63900;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-header span {
            font-weight: 800;
            font-size: 14px;
            color: #111111;
        }

        .nav-list {
            list-style: none;
            padding: 10px 0;
            flex-grow: 1;
        }

        .nav-item {
            position: relative;
        }

        .nav-item.active {
            background-color: #b8b8b8;
        }

        .nav-active-bar {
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
            color: #111111;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.2s;
        }

        .nav-item.active a {
            font-weight: 800;
            color: #000000;
        }

        .nav-item a:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .sidebar-footer {
            padding: 20px 22px;
            border-top: 1px solid #c5c5c5;
            width: 100%;
        }

        .logout-btn {
            background: none;
            border: none;
            color: #111111;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            text-align: left;
            padding: 0;
        }

        .main-content {
            flex-grow: 1;
            padding: 30px;
            z-index: 2;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hub-title {
            background: #222;
            color: white;
            padding: 10px 40px;
            border-radius: 8px;
            font-size: 22px;
            letter-spacing: 2px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.4);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            width: 100%;
            max-width: 1000px;
            margin-bottom: 25px;
        }

        .card {
            background: rgba(153, 34, 34, 0.9);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            color: white;
        }

        .card-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .profile-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .avatar-box {
            width: 70px;
            height: 70px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            flex-shrink: 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .avatar-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-inputs {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .static-input {
            width: 100%;
            padding: 10px 15px;
            background: rgba(220, 220, 220, 0.75);
            border: none;
            border-radius: 20px;
            color: #333;
            font-size: 14px;
        }

        .safety-status-box {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .status-text {
            font-size: 16px;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .status-badge.safe {
            color: #4ade80;
        }

        .status-badge.danger {
            color: #ff4d4d;
        }

        .toggle-btn {
            padding: 8px 25px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 15px;
            border: none;
            transition: background 0.3s ease;
        }

        .toggle-btn.btn-safe {
            background: #22c55e;
            color: white;
        }

        .toggle-btn.btn-danger {
            background: #dc3545;
            color: white;
        }

        .toggle-subtext {
            font-size: 12px;
            color: #f3f3f3;
        }

        .emergency-card {
            width: 100%;
            max-width: 1000px;
            background: rgba(153, 34, 34, 0.9);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.4);
            color: white;
            text-align: center;
        }

        .request-btn {
            background: #111;
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .request-btn:hover {
            background: #222;
        }

        .upload-section {
            text-align: left;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .upload-boxes {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .media-box {
            width: 70px;
            height: 70px;
            background: rgba(220, 220, 220, 0.75);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            cursor: pointer;
            flex-shrink: 0;
            transition: background 0.2s;
        }

        .media-box:hover {
            background: rgba(255, 255, 255, 0.9);
        }

        .details-textarea {
            flex-grow: 1;
            height: 70px;
            background: rgba(220, 220, 220, 0.75);
            border: none;
            border-radius: 10px;
            padding: 12px;
            color: #333;
            font-size: 13px;
            resize: none;
            outline: none;
        }

        .details-textarea::placeholder {
            color: #555;
        }

        @media (max-width: 850px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>
                <span>User Resident Module</span>
            </div>

            <ul class="nav-list">
                <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    @if(request()->routeIs('dashboard'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('dashboard') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                    @if(request()->routeIs('reports*'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('reports') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                        <span>Reports</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('profile*') ? 'active' : '' }}">
                    @if(request()->routeIs('profile*'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('profile') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span>My Profile</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('emergency-contacts*') ? 'active' : '' }}">
                    @if(request()->routeIs('emergency-contacts*'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('emergency-contacts') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                        <span>Emergency Contacts</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('safety-status*') ? 'active' : '' }}">
                    @if(request()->routeIs('safety-status*'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('safety-status') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                        <span>Safety Status</span>
                    </a>
                </li>

                <li class="nav-item {{ request()->routeIs('mapping*') ? 'active' : '' }}">
                    @if(request()->routeIs('mapping*'))
                        <div class="nav-active-bar"></div>
                    @endif
                    <a href="{{ route('mapping') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.1V5l6 2.1v11.9z"/></svg>
                        <span>Navigation and Mapping</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg class="nav-icon" viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <h1 class="hub-title">RESIDENT SAFETY HUB</h1>

        <div class="dashboard-grid">
            <div class="card">
                <h2 class="card-title">PROFILE SET UP</h2>
                <div class="profile-content">
                    <div class="avatar-box">
                        @if(Auth::user()->profile_photo)
                            <img src="{{ asset('storage/' . Auth::user()->profile_photo) }}" alt="Profile Avatar">
                        @else
                            <span>👤</span>
                        @endif
                    </div>
                    <div class="profile-inputs">
                        <div class="static-input">{{ Auth::user()->name }}</div>
                        <div class="static-input">{{ Auth::user()->address }}</div>
                        <div class="static-input">{{ Auth::user()->phone }}</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2 class="card-title">SAFETY STATUS</h2>
                <div class="safety-status-box">
                    <div class="status-text">
                        My Status: <span id="statusBadge" class="status-badge safe">I AM SAFE</span>
                    </div>

                    <button id="safetyToggleBtn" class="toggle-btn btn-safe" onclick="toggleSafetyStatus()">
                        <span>ON</span> ✔
                    </button>
                    <div class="toggle-subtext">Toggle to 'Not Safe' to alert emergency services.</div>
                </div>
            </div>
        </div>

        <div class="emergency-card">
            <h2 class="card-title" style="margin-bottom: 15px;">EMERGENCY FIRE-HELP REQUEST</h2>

            <form id="fireHelpForm">
                @csrf
                <button type="button" class="request-btn" onclick="confirmFireHelpRequest()">🔥 Request Fire-Help Request</button>

                <div class="upload-section">
                    <p style="margin-bottom: 8px; font-weight: bold;">Visual Media Upload</p>
                    <p style="font-size: 11px; margin-bottom: 10px; color: #ddd;">Upload photos or videos of the situation.</p>

                    <div class="upload-boxes">
                        <input type="file" id="photoInput" name="photo" accept="image/*" style="display: none;" onchange="updateFileFeedback('photo')">
                        <input type="file" id="videoInput" name="video" accept="video/*" style="display: none;" onchange="updateFileFeedback('video')">

                        <div class="media-box" title="Upload Photo" onclick="document.getElementById('photoInput').click()">📷</div>
                        <div class="media-box" title="Upload Video" onclick="document.getElementById('videoInput').click()">🎥</div>
                        <textarea id="emergencyDetails" class="details-textarea" placeholder="Add details here to add the situation's information."></textarea>
                    </div>

                    <div id="fileFeedback" style="font-size: 12px; margin-top: 8px; color: #4ade80;"></div>
                </div>
            </form>
        </div>
    </div>

    <div id="safetyModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: #992222; border-radius: 12px; padding: 25px; width: 400px; max-width: 90%; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.5); color: white; border: 1px solid rgba(255,255,255,0.2);">
            <h3 style="margin-bottom: 15px; font-size: 18px; letter-spacing: 1px;">⚠️ EMERGENCY STATUS CHANGE</h3>
            <p style="font-size: 14px; margin-bottom: 25px; line-height: 1.4;">Are you sure you want to mark yourself as <strong>NOT SAFE</strong>? Emergency services will be notified.</p>
            <div style="display: flex; justify-content: center; gap: 15px;">
                <button id="modalConfirmBtn" style="background: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; cursor: pointer;">Yes, Alert Emergency</button>
                <button id="modalCancelBtn" style="background: #444; color: white; border: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>

    <div id="fireRequestModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center;">
        <div style="background: #992222; border-radius: 12px; padding: 25px; width: 400px; max-width: 90%; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.5); color: white; border: 1px solid rgba(255,255,255,0.2);">
            <h3 style="margin-bottom: 15px; font-size: 18px; letter-spacing: 1px;">🔥 FIRE-HELP REQUEST</h3>
            <p style="font-size: 14px; margin-bottom: 25px; line-height: 1.4;">Are you sure you want to send an Emergency Fire-Help Request? Emergency responders will be dispatched.</p>
            <div style="display: flex; justify-content: center; gap: 15px;">
                <button id="fireModalConfirmBtn" style="background: #dc3545; color: white; border: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; cursor: pointer;">Yes, Send Request</button>
                <button id="fireModalCancelBtn" style="background: #444; color: white; border: none; padding: 10px 20px; border-radius: 20px; font-weight: bold; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>

    <div id="statusAlertModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 10000; justify-content: center; align-items: center;">
        <div style="background: #992222; border-radius: 12px; padding: 25px; width: 400px; max-width: 90%; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.5); color: white; border: 1px solid rgba(255,255,255,0.2);">
            <h3 id="statusAlertTitle" style="margin-bottom: 15px; font-size: 18px; letter-spacing: 1px;">NOTIFICATION</h3>
            <p id="statusAlertMessage" style="font-size: 14px; margin-bottom: 25px; line-height: 1.4;"></p>
            <button onclick="closeStatusAlert()" style="background: #22c55e; color: white; border: none; padding: 10px 25px; border-radius: 20px; font-weight: bold; cursor: pointer;">OK</button>
        </div>
    </div>

    <script>
        let isSafe = true;

        function showCustomAlert(title, message) {
            document.getElementById('statusAlertTitle').textContent = title;
            document.getElementById('statusAlertMessage').textContent = message;
            document.getElementById('statusAlertModal').style.display = 'flex';
        }

        function closeStatusAlert() {
            document.getElementById('statusAlertModal').style.display = 'none';
        }

        function toggleSafetyStatus() {
            const modal = document.getElementById('safetyModal');

            if (isSafe) {
                modal.style.display = 'flex';
            } else {
                executeSafetyToggle();
            }

            document.getElementById('modalConfirmBtn').onclick = function() {
                modal.style.display = 'none';
                executeSafetyToggle();
            };

            document.getElementById('modalCancelBtn').onclick = function() {
                modal.style.display = 'none';
            };
        }

        async function executeSafetyToggle() {
            const btn = document.getElementById('safetyToggleBtn');
            const statusBadge = document.getElementById('statusBadge');

            isSafe = !isSafe;

            if (!isSafe) {
                btn.innerHTML = '<span>OFF</span> ✖';
                btn.className = 'toggle-btn btn-danger';
                statusBadge.textContent = 'NOT SAFE';
                statusBadge.className = 'status-badge danger';
            } else {
                btn.innerHTML = '<span>ON</span> ✔';
                btn.className = 'toggle-btn btn-safe';
                statusBadge.textContent = 'I AM SAFE';
                statusBadge.className = 'status-badge safe';
            }

            try {
                const response = await fetch('/api/safety-status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        user: '{{ Auth::user()->name }}',
                        isSafe: isSafe,
                        timestamp: new Date().toISOString()
                    })
                });

                const result = await response.json();
                console.log('Server response:', result);
            } catch (error) {
                console.error('Error updating safety status:', error);
            }
        }

        function updateFileFeedback(type) {
            const feedback = document.getElementById('fileFeedback');
            if (type === 'photo') {
                const file = document.getElementById('photoInput').files[0];
                if (file) feedback.textContent = `📷 Attached Photo: ${file.name}`;
            } else if (type === 'video') {
                const file = document.getElementById('videoInput').files[0];
                if (file) feedback.textContent = `🎥 Attached Video: ${file.name}`;
            }
        }

        function confirmFireHelpRequest() {
            const details = document.getElementById('emergencyDetails').value;
            const photo = document.getElementById('photoInput').files[0];
            const video = document.getElementById('videoInput').files[0];

            if (!details.trim() && !photo && !video) {
                showCustomAlert("INCOMPLETE REQUEST", "Please provide details or attach a photo/video before requesting emergency fire help.");
                return;
            }

            const fireModal = document.getElementById('fireRequestModal');
            fireModal.style.display = 'flex';

            document.getElementById('fireModalConfirmBtn').onclick = function() {
                fireModal.style.display = 'none';
                submitFireHelpRequest(details, photo, video);
            };

            document.getElementById('fireModalCancelBtn').onclick = function() {
                fireModal.style.display = 'none';
            };
        }

        async function submitFireHelpRequest(details, photo, video) {
            let formData = new FormData();
            formData.append('user', '{{ Auth::user()->name }}');
            formData.append('details', details);
            if (photo) formData.append('photo', photo);
            if (video) formData.append('video', video);
            formData.append('timestamp', new Date().toISOString());

            try {
                const response = await fetch('/dashboard/fire-help-request', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });

                const result = await response.json();
                if (response.ok && result.success) {
                    showCustomAlert("SUCCESS", "Emergency Fire-Help Request successfully submitted! Responders have been notified.");
                    document.getElementById('fireHelpForm').reset();
                    document.getElementById('fileFeedback').textContent = '';
                } else {
                    let errorMsg = result.message || 'Failed to submit request.';
                    if (result.errors) {
                        errorMsg += '\n' + Object.values(result.errors).flat().join('\n');
                    }
                    showCustomAlert("ERROR", errorMsg);
                }
            } catch (error) {
                console.error('Error submitting emergency request:', error);
                showCustomAlert("CONNECTION ERROR", "An error occurred connecting to the server.");
            }
        }
    </script>
</body>
</html>