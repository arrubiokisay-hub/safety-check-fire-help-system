<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Resident Safety Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', 'Arial', sans-serif;
        }

        body {
            background-color: #121212;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
        }

        .dashboard-container {
            display: flex;
            width: 100vw;
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.65)),
                        url('{{ asset('images/bg.jpg') }}') center/cover no-repeat fixed;
        }

        .sidebar {
            width: 280px;
            background-color: #d1d1d1;
            color: #111111;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-shrink: 0;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.5);
            z-index: 10;
        }

        .sidebar-header {
            background-color: #f3a397;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 14px;
            color: #111111;
            border-bottom: 1px solid #c5baba;
        }

        .nav-list {
            list-style: none;
            padding: 10px 0;
        }

        .nav-item {
            position: relative;
        }

        .nav-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 22px;
            color: #111111;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: background 0.15s ease;
        }

        .nav-item a:hover {
            background-color: rgba(0, 0, 0, 0.05);
        }

        .nav-item.active {
            background-color: #b8b8b8;
        }

        .nav-item.active a {
            font-weight: 800;
            color: #000000;
        }

        .active-indicator {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background-color: #cc2222;
        }

        .sidebar-footer {
            padding: 20px 22px;
            border-top: 1px solid #c5c5c5;
        }

        .logout-btn {
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0;
            color: #111111;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            width: 100%;
            text-align: left;
        }

        .main-content {
            flex: 1;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-y: auto;
        }

        .page-title-banner {
            background-color: #1a1a1a;
            color: #ffffff;
            padding: 14px 45px;
            border-radius: 10px;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
            margin-bottom: 35px;
            border: 1px solid #333;
        }

        .profile-card {
            width: 100%;
            max-width: 650px;
            background-color: #9c332c;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.6);
            position: relative;
        }

        .card-title {
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 25px;
            color: #ffffff;
            text-align: center;
        }

        .profile-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .profile-avatar-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 5px;
        }

        .avatar-circle {
            width: 65px;
            height: 65px;
            background-color: #ffffff;
            border-radius: 50%;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            cursor: pointer;
            position: relative;
            transition: transform 0.2s;
        }

        .avatar-circle:hover {
            transform: scale(1.05);
        }

        .avatar-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .input-group {
            position: relative;
            width: 100%;
        }

        .profile-input {
            width: 100%;
            height: 44px;
            background-color: #d1b1ab;
            border: none;
            border-radius: 22px;
            padding: 0 45px 0 20px;
            font-size: 14px;
            color: #222;
            outline: none;
            font-weight: 700;
        }

        .profile-input::placeholder {
            color: #555555;
        }

        .location-icon-btn {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #333;
            font-size: 16px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .location-icon-btn:hover {
            color: #000;
        }

        .verified-badge {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #1f7a3e;
            font-size: 12px;
            font-weight: 800;
        }

        .error-box {
            background: #fce8e6;
            color: #b02020;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 700;
        }

        .progress-section {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .progress-label {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
        }

        .progress-bar-bg {
            width: 100%;
            height: 8px;
            background-color: rgba(0, 0, 0, 0.3);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar-fill {
            width: 45%;
            height: 100%;
            background-color: #ffffff;
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .progress-percent {
            font-size: 11px;
            color: #fce8e6;
            font-weight: 700;
        }

        .save-btn {
            background-color: #000000;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 10px 30px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            align-self: flex-end;
            margin-top: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            transition: background 0.2s;
        }

        .save-btn:hover {
            background-color: #222;
        }

        #locationModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .location-modal-card {
            width: 480px;
            max-width: 90%;
            background: linear-gradient(rgba(240, 240, 240, 0.45), rgba(240, 240, 240, 0.45)),
                        url('{{ asset('images/mapping.jpg') }}') center/cover no-repeat;
            border-radius: 20px;
            padding: 40px 30px 35px 30px;
            text-align: center;
            color: #111;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.6);
            border: 3px solid #4a89dc;
            position: relative;
        }

        .close-modal-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #1c1c1c;
            color: #ffffff;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
            z-index: 5;
        }

        .modal-map-pin-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 5px;
        }

        .modal-map-pin {
            width: 50px;
            height: 50px;
            background-color: #ff3b30;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            margin-bottom: 4px;
        }

        .modal-map-pin::after {
            content: '';
            width: 18px;
            height: 18px;
            background-color: #e5e3db;
            border-radius: 50%;
        }

        .pin-shadow-ring {
            width: 36px;
            height: 9px;
            border: 2.5px solid #ff3b30;
            border-radius: 50%;
            opacity: 0.85;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
        }

        .modal-title {
            font-size: 22px;
            font-weight: 900;
            margin-bottom: 12px;
            color: #111111;
            letter-spacing: 0.3px;
        }

        .modal-desc {
            font-size: 13.5px;
            line-height: 1.5;
            color: #222222;
            font-weight: 700;
            margin-bottom: 28px;
            padding: 0 10px;
        }

        .allow-access-btn {
            background-color: #b93830;
            color: white;
            border: none;
            border-radius: 30px;
            padding: 13px 42px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(185, 56, 48, 0.4);
            transition: background 0.2s;
        }

        .allow-access-btn:hover {
            background-color: #9b2c25;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">

        <aside class="sidebar">
            <div>
                <div class="sidebar-header">
                    <div style="width: 34px; height: 34px; border-radius: 50%; overflow: hidden; background: #e63900; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span>User Resident Module</span>
                </div>

                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('reports') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="nav-item active">
                        <div class="active-indicator"></div>
                        <a href="{{ route('profile') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('emergency-contacts') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                            <span>Emergency Contacts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('safety-status') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                            <span>Safety Status</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('mapping') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.1V5l6 2.1v11.9z"/></svg>
                            <span>Navigation and Mapping</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-footer">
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
            <div class="page-title-banner">RESIDENT SAFETY HUB</div>

            <div class="profile-card">
                <h2 class="card-title">PROFILE SET UP</h2>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                    @csrf
                    @method('PUT')

                    @if(session('status'))
                        <div style="background: #4caf50; color: white; padding: 10px; border-radius: 8px; text-align: center; font-size: 13px; font-weight: 600;">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="error-box">
                            @foreach ($errors->all() as $error)
                                <div>• {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <div class="profile-avatar-row">
                        <div class="avatar-circle" onclick="document.getElementById('profilePhotoInput').click()" title="Click to change profile picture">
                            @if(isset($user->profile_photo) && $user->profile_photo)
                                <img id="avatarPreview" src="{{ asset('storage/' . $user->profile_photo) }}" alt="Profile Avatar">
                            @else
                                <img id="avatarPreview" src="" alt="Profile Avatar" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                <span id="avatarPlaceholder" style="font-size: 26px; color: #111;">👤</span>
                            @endif
                        </div>
                        <input type="file" id="profilePhotoInput" name="profile_photo" accept="image/*" style="display: none;" onchange="previewImage(event)">

                        <div style="font-size: 13px; color: #ffffff; font-weight: 600;">
                            Update your personal information and credentials below. Click the avatar icon to change your photo.
                        </div>
                    </div>

                    @php
                        $nameParts = explode(' ', trim($user->name ?? ''));
                        $firstName = $nameParts[0] ?? '';

                        if (count($nameParts) === 3) {
                            $middleName = $nameParts[1];
                            $surname = $nameParts[2];
                        } elseif (count($nameParts) > 3) {
                            $middleName = $nameParts[1];
                            $surname = implode(' ', array_slice($nameParts, 2));
                        } else {
                            $middleName = '';
                            $surname = $nameParts[1] ?? '';
                        }
                    @endphp

                    <div class="input-group">
                        <input type="text" name="first_name" class="profile-input" placeholder="First Name:" value="{{ old('first_name', $firstName) }}" required>
                    </div>

                    <div class="input-group">
                        <input type="text" name="middle_name" class="profile-input" placeholder="Middle Name:" value="{{ old('middle_name', $middleName) }}">
                    </div>

                    <div class="input-group">
                        <input type="text" name="surname" class="profile-input" placeholder="Surname:" value="{{ old('surname', $surname) }}" required>
                    </div>

                    <div class="input-group">
                        <input type="text" id="locationInput" name="address" class="profile-input" placeholder="Location:" value="{{ old('address', $user->address ?? '') }}" required>
                        <button type="button" class="location-icon-btn" onclick="openLocationModal()" title="Detect Location">
                            <i class="fa-solid fa-location-dot"></i>
                        </button>
                    </div>

                    <div class="input-group">
                        <input
                            type="text"
                            name="phone"
                            class="profile-input"
                            placeholder="Phone Number (09XXXXXXXXX):"
                            value="{{ old('phone', $user->phone ?? '') }}"
                            inputmode="numeric"
                            pattern="09[0-9]{9}"
                            maxlength="11"
                            oninput="this.value = this.value.replace(/\D/g, '').slice(0, 11)"
                            required
                        >
                        <span class="verified-badge">11-Digit Format</span>
                    </div>

                    <div class="progress-section">
                        <span class="progress-label">Profile Completion</span>
                        <div class="progress-bar-bg">
                            <div class="progress-bar-fill"></div>
                        </div>
                        <span class="progress-percent">45% Complete</span>
                    </div>

                    <button type="submit" class="save-btn">Save Profile</button>
                </form>
            </div>
        </main>
    </div>

    <div id="locationModal">
        <div class="location-modal-card">
            <button type="button" class="close-modal-btn" onclick="closeLocationModal()">✕</button>
            <div class="modal-map-pin-container">
                <div class="modal-map-pin"></div>
                <div class="pin-shadow-ring"></div>
            </div>
            <h3 class="modal-title">Enable Location Tracking</h3>
            <p class="modal-desc">
                To provide accurate emergency response and local safety updates, we need access to your device's location.
            </p>
            <button type="button" class="allow-access-btn" onclick="requestUserLocation()">Allow Access</button>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function () {
                const output = document.getElementById('avatarPreview');
                output.src = reader.result;
                output.style.display = 'block';
                const placeholder = document.getElementById('avatarPlaceholder');
                if (placeholder) {
                    placeholder.style.display = 'none';
                }
                updateProfileProgress();
            };
            if (event.target.files[0]) {
                reader.readAsDataURL(event.target.files[0]);
            }
        }

        function openLocationModal() {
            document.getElementById('locationModal').style.display = 'flex';
        }

        function closeLocationModal() {
            document.getElementById('locationModal').style.display = 'none';
        }

        function requestUserLocation() {
            const locationInput = document.getElementById('locationInput');

            if (navigator.geolocation) {
                locationInput.value = "Detecting location...";
                closeLocationModal();

                navigator.geolocation.getCurrentPosition(
                    async function (position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;

                        try {
                            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
                            const data = await response.json();

                            if (data && data.display_name) {
                                locationInput.value = data.display_name;
                            } else {
                                locationInput.value = `Lat: ${lat.toFixed(4)}, Lon: ${lon.toFixed(4)}`;
                            }
                        } catch (error) {
                            locationInput.value = `Lat: ${lat.toFixed(4)}, Lon: ${lon.toFixed(4)}`;
                        }
                        updateProfileProgress();
                    },
                    function (error) {
                        alert("Unable to retrieve your location. Please check browser permissions.");
                        locationInput.value = "";
                        updateProfileProgress();
                    }
                );
            } else {
                alert("Geolocation is not supported by your browser.");
                closeLocationModal();
            }
        }

        function updateProfileProgress() {
            const firstName = document.querySelector('input[name="first_name"]').value.trim();
            const middleName = document.querySelector('input[name="middle_name"]').value.trim();
            const surname = document.querySelector('input[name="surname"]').value.trim();
            const address = document.querySelector('input[name="address"]').value.trim();
            const phone = document.querySelector('input[name="phone"]').value.trim();
            const photoInput = document.getElementById('profilePhotoInput');
            const avatarImg = document.getElementById('avatarPreview');

            const hasPhoto = (photoInput.files && photoInput.files.length > 0) || (avatarImg.src && avatarImg.src !== window.location.href && avatarImg.style.display !== 'none');

            const totalFields = 6;
            let filledCount = 0;

            if (firstName !== '') filledCount++;
            if (middleName !== '') filledCount++;
            if (surname !== '') filledCount++;
            if (address !== '') filledCount++;
            if (phone !== '') filledCount++;
            if (hasPhoto) filledCount++;

            const percentage = Math.round((filledCount / totalFields) * 100);

            const progressBarFill = document.querySelector('.progress-bar-fill');
            const progressPercent = document.querySelector('.progress-percent');

            if (progressBarFill) {
                progressBarFill.style.width = percentage + '%';
            }
            if (progressPercent) {
                progressPercent.textContent = percentage + '% Complete';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const inputs = document.querySelectorAll('.profile-input');
            inputs.forEach(input => {
                input.addEventListener('input', updateProfileProgress);
            });
            updateProfileProgress();
        });
    </script>
</body>
</html>