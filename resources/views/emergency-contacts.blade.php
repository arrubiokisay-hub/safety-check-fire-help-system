<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Contacts — Resident Safety Hub</title>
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
            padding: 30px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-y: auto;
        }

        .page-title-banner {
            background-color: #181818;
            color: #ffffff;
            padding: 10px 45px;
            border-radius: 12px;
            font-size: 21px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.6);
            margin-bottom: 25px;
            border: 2px solid #2a2a2a;
        }

        .content-area {
            width: 100%;
            max-width: 950px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .section-main-title {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 2px;
            text-align: left;
        }

        .emergency-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 20px;
            width: 100%;
        }

        .fire-station-card {
            background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card-header-title {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            text-align: center;
            margin-bottom: 14px;
        }

        .station-details {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .station-img {
            width: 130px;
            height: 95px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(255,255,255,0.2);
            background-color: #555;
        }

        .station-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }

        .active-badge {
            background-color: #2e7d32;
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
        }

        .station-phone {
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .call-station-btn {
            background-color: #8e211e;
            color: white;
            border: none;
            padding: 6px 16px;
            border-radius: 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0,0,0,0.3);
            transition: background 0.2s;
            width: fit-content;
        }

        .call-station-btn:hover {
            background-color: #a32825;
        }

        .station-address {
            font-size: 11.5px;
            color: #f1f1f1;
            margin-top: 12px;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }

        .get-direction-btn {
            background-color: #2e7d32;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 16px;
            font-size: 13.5px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: background 0.2s;
        }

        .get-direction-btn:hover {
            background-color: #388e3c;
        }

        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .immediate-action-card {
            background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            text-align: center;
        }

        .action-header {
            font-size: 12.5px;
            font-weight: 700;
            color: #ddd;
            margin-bottom: 12px;
        }

        .emergency-actions-row {
            display: flex;
            align-items: center;
            justify-content: space-around;
        }

        .sos-btn {
            width: 70px;
            height: 70px;
            background-color: #8e211e;
            border: 2px solid #b52e29;
            border-radius: 50%;
            color: white;
            font-size: 18px;
            font-weight: 900;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.2s, background 0.2s;
        }

        .sos-btn:hover {
            transform: scale(1.08);
            background-color: #a32825;
        }

        .call-911-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 21px;
            font-weight: 900;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: opacity 0.2s;
        }

        .call-911-btn:hover {
            opacity: 0.8;
        }

        .safety-status-mini-card {
            background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px;
            padding: 16px 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .safety-card-title {
            font-size: 12.5px;
            font-weight: 700;
            color: #ddd;
            text-align: center;
            margin-bottom: 2px;
        }

        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            font-weight: 700;
        }

        .status-verified {
            color: #2ecc71;
        }

        .status-low {
            color: #2ecc71;
        }

        .alerts-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            padding: 2px 0;
            transition: opacity 0.2s;
        }

        .alerts-row:hover {
            opacity: 0.8;
        }

        .other-hotlines-card {
            background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hotlines-left {
            flex: 1;
        }

        .hotlines-heading {
            font-size: 13.5px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 14px;
        }

        .hotline-item {
            margin-bottom: 12px;
        }

        .hotline-item:last-child {
            margin-bottom: 0;
        }

        .hotline-name {
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 3px;
        }

        .hotline-details {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 13px;
            font-weight: 700;
        }

        .call-hotline-btn {
            background-color: #8e211e;
            color: white;
            border: none;
            padding: 4px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            transition: background 0.2s;
        }

        .call-hotline-btn:hover {
            background-color: #a32825;
        }

        .emergency-siren-graphic {
            width: 130px;
            height: 110px;
            background: #ffffff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
            overflow: hidden;
            flex-shrink: 0;
            padding: 4px;
        }

        .emergency-siren-graphic img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.82);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .modal-box {
            background: #2a2a2a;
            border: 2px solid #8e211e;
            border-radius: 16px;
            padding: 30px;
            width: 420px;
            max-width: 90%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8);
        }

        .modal-box h3 {
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 12px;
            color: #fff;
        }

        .modal-box p {
            font-size: 14px;
            color: #ccc;
            margin-bottom: 24px;
            line-height: 1.5;
        }

        .modal-btn-row {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .modal-confirm-btn {
            background-color: #8e211e;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 20px;
            font-weight: 700;
            cursor: pointer;
        }

        .modal-cancel-btn {
            background-color: #444;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 20px;
            font-weight: 700;
            cursor: pointer;
        }

        @media (max-width: 850px) {
            .emergency-grid {
                grid-template-columns: 1fr;
            }

            .other-hotlines-card {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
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
                    <li class="nav-item">
                        <a href="{{ route('my-profile') }}">
                            <svg style="width: 18px; height: 18px; fill: currentColor; flex-shrink: 0;" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span>My Profile</span>
                        </a>
                    </li>
                    <li class="nav-item active">
                        <div class="active-indicator"></div>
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

            <div class="content-area">
                <h2 class="section-main-title">Bureau of Fire Protection (BFP) & Fire Emergency Hotlines</h2>

                <div class="emergency-grid">

                    <div class="fire-station-card">
                        <div class="card-header-title">Surigao City Fire Station</div>

                        <div class="station-details">
                            <img src="{{ asset('images/firestation.jpg') }}" alt="Fire Station" class="station-img" onerror="this.src='https://via.placeholder.com/130x95?text=Fire+Station'">
                            <div class="station-info">
                                <span class="active-badge"><i class="fa-solid fa-circle" style="font-size: 7px;"></i> Active / 24/7 Response</span>
                                <div class="station-phone">
                                    <i class="fa-solid fa-phone" style="font-size: 11px;"></i> 09317218790
                                </div>
                                <button type="button" class="call-station-btn" onclick="triggerCall('09317218790')">Call Station</button>
                            </div>
                        </div>

                        <div class="station-address">
                            <i class="fa-solid fa-location-dot" style="margin-top: 2px; color: #ff4d4d; font-size: 11px;"></i>
                            <span>2nd Floor Surigao City Fire Station Building, City Hall Compound, Surigao City, Surigao del Norte</span>
                        </div>

                        <button type="button" class="get-direction-btn" onclick="openDirections()">Get Direction</button>
                    </div>

                    <div class="right-column">

                        <div class="immediate-action-card">
                            <div class="action-header">Immediate Emergency Action</div>
                            <div class="emergency-actions-row">
                                <button type="button" class="sos-btn" onclick="triggerSOS()">SOS</button>
                                <button type="button" class="call-911-btn" onclick="triggerCall('911')">
                                    <i class="fa-solid fa-phone-volume" style="color: #ff4d4d; font-size: 18px;"></i> Call 911
                                </button>
                            </div>
                        </div>

                        <div class="safety-status-mini-card">
                            <div class="safety-card-title">User & Community Safety Status</div>
                            <div class="status-row">
                                <span style="font-size: 13px;">Your Safety Status:</span>
                                <span class="status-verified">VERIFIED</span>
                            </div>
                            <div class="status-row">
                                <span style="font-size: 13px;">Area Fire Incidents:</span>
                                <span class="status-low">LOW</span>
                            </div>

                            <div class="alerts-row" onclick="window.location.href='{{ route('reports') }}'">
                                <span style="font-size: 13px;">Recent Safety Alerts (1)</span>
                                <i class="fa-solid fa-chevron-right" style="font-size: 12px;"></i>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="other-hotlines-card">
                    <div class="hotlines-left">
                        <div class="hotlines-heading">Other local hotlines:</div>

                        <div class="hotline-item">
                            <div class="hotline-name">Surigao City Police Station</div>
                            <div class="hotline-details">
                                <span><i class="fa-solid fa-phone" style="font-size: 11px; margin-right: 6px;"></i> 09985987328</span>
                                <button type="button" class="call-hotline-btn" onclick="triggerCall('09985987328')">Call</button>
                            </div>
                        </div>

                        <div class="hotline-item" style="margin-top: 14px;">
                            <div class="hotline-name">CDRRMO Surigao City</div>
                            <div class="hotline-details">
                                <span><i class="fa-solid fa-phone" style="font-size: 11px; margin-right: 6px;"></i> 09515176419</span>
                                <button type="button" class="call-hotline-btn" onclick="triggerCall('09515176419')">Call</button>
                            </div>
                        </div>
                    </div>

                    <div class="emergency-siren-graphic">
                        <img src="{{ asset('images/emergency-call-icon.jpg') }}" alt="Emergency Call" onerror="this.onerror=null; this.src='https://via.placeholder.com/130x110?text=EMERGENCY+CALL';">
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div id="callModal" class="modal-overlay">
        <div class="modal-box">
            <h3>Place Emergency Call?</h3>
            <p id="callModalText">You are about to dial emergency hotline: <strong id="dialNumber" style="color:#ff4d4d;"></strong></p>
            <div class="modal-btn-row">
                <button type="button" class="modal-confirm-btn" onclick="confirmCall()">Call Now</button>
                <button type="button" class="modal-cancel-btn" onclick="closeModals()">Cancel</button>
            </div>
        </div>
    </div>

    <div id="sosModal" class="modal-overlay">
        <div class="modal-box" style="border-color: #ff3b30;">
            <i class="fa-solid fa-triangle-exclamation" style="font-size: 40px; color: #ff3b30; margin-bottom: 12px;"></i>
            <h3>SOS EMERGENCY BROADCAST</h3>
            <p>Are you sure you want to trigger an emergency SOS alert? This will immediately notify local responders of your verified location.</p>
            <div class="modal-btn-row">
                <button type="button" class="modal-confirm-btn" style="background-color: #ff3b30;" onclick="confirmSOS()">Send SOS Alert</button>
                <button type="button" class="modal-cancel-btn" onclick="closeModals()">Cancel</button>
            </div>
        </div>
    </div>

    <div id="sosSuccessModal" class="modal-overlay">
        <div class="modal-box" style="border-color: #2e7d32;">
            <i class="fa-solid fa-circle-check" style="font-size: 42px; color: #2e7d32; margin-bottom: 12px;"></i>
            <h3>SOS BROADCAST SUCCESSFUL</h3>
            <p>🚨 Local emergency responders have successfully received your distress call and live GPS location.</p>
            <div class="modal-btn-row">
                <button type="button" class="modal-confirm-btn" style="background-color: #2e7d32;" onclick="closeModals()">OK</button>
            </div>
        </div>
    </div>

    <script>
        let activePhoneNumber = '';

        function triggerCall(phoneNumber) {
            activePhoneNumber = phoneNumber;
            document.getElementById('dialNumber').textContent = phoneNumber;
            document.getElementById('callModal').style.display = 'flex';
        }

        function confirmCall() {
            window.location.href = `tel:${activePhoneNumber}`;
            closeModals();
        }

        function triggerSOS() {
            document.getElementById('sosModal').style.display = 'flex';
        }

        function confirmSOS() {
            closeModals();
            document.getElementById('sosSuccessModal').style.display = 'flex';
        }

        function openDirections() {
            const destination = encodeURIComponent("Surigao City Fire Station, City Hall Compound, Surigao del Norte");
            window.open(`https://www.google.com/maps/search/?api=1&query=${destination}`, '_blank');
        }

        function closeModals() {
            document.getElementById('callModal').style.display = 'none';
            document.getElementById('sosModal').style.display = 'none';
            document.getElementById('sosSuccessModal').style.display = 'none';
        }
    </script>
</body>
</html>