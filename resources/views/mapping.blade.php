<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation and Mapping — Resident Safety Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Leaflet CSS for Map -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Montserrat', sans-serif, Arial; }
        body { background-color: #121212; color: #ffffff; min-height: 100vh; display: flex; overflow-x: hidden; }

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
            padding-bottom: 20px;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.5);
            z-index: 10;
        }

        .sidebar-header {
            background-color: #f3a397;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 15px;
            color: #331411;
        }

        .nav-list { list-style: none; margin-top: 10px; }
        .nav-item a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 14px 24px;
            color: #222222;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        .nav-item.active { background-color: #b8b8b8; position: relative; }
        .nav-item.active a { font-weight: 800; color: #000; }
        .active-indicator { position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222; }

        .logout-btn {
            background: transparent; border: none; display: flex; align-items: center; gap: 14px;
            padding: 14px 24px; color: #111; font-size: 15px; font-weight: 800; cursor: pointer; width: 100%; text-align: left;
        }

        .main-content {
            flex: 1; padding: 30px 40px; display: flex; flex-direction: column; align-items: center; overflow-y: auto;
        }

        .page-title-banner {
            background-color: #181818; color: #ffffff; padding: 10px 45px; border-radius: 12px;
            font-size: 21px; font-weight: 900; letter-spacing: 2px; text-transform: uppercase;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.6); margin-bottom: 25px; border: 2px solid #2a2a2a;
        }

        .content-area {
            width: 100%; max-width: 850px; background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px; padding: 25px 35px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            display: flex; flex-direction: column; gap: 20px; border: 1px solid rgba(255,255,255,0.1);
        }

        .section-header-title { font-size: 17px; font-weight: 900; color: #ffffff; letter-spacing: 0.5px; }

        .mapping-card-box {
            background-color: rgba(128, 35, 35, 0.85);
            border-radius: 16px;
            padding: 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 25px;
            box-shadow: inset 0 2px 10px rgba(0,0,0,0.4);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .map-graphic-container {
            width: 280px;
            height: 200px;
            background-color: #e5e7eb;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 25px rgba(0,0,0,0.5);
            position: relative;
            transform: rotate(-6deg);
            overflow: hidden;
            border: 4px solid #00bfff;
        }

        #leafletMapThumb { width: 100%; height: 100%; z-index: 1; }

        .map-buttons-row {
            display: flex; gap: 20px; width: 100%; max-width: 450px; justify-content: center;
        }

        .map-action-btn {
            background-color: #a82020; color: #ffffff; border: none; padding: 12px 28px;
            border-radius: 20px; font-size: 14px; font-weight: 900; cursor: pointer;
            text-decoration: none; box-shadow: 0 4px 15px rgba(0,0,0,0.4);
            transition: transform 0.2s, background 0.2s; text-align: center; flex: 1;
        }
        .map-action-btn:hover { background-color: #c52525; transform: translateY(-2px); }

        .map-modal-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background-color: rgba(0, 0, 0, 0.8); display: none; align-items: center; justify-content: center;
            z-index: 1000; animation: fadeIn 0.2s ease-in-out;
        }
        .map-modal-box {
            background-color: rgba(110, 22, 20, 0.92); border-radius: 20px;
            width: 90%; max-width: 750px; padding: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.8); display: flex; flex-direction: column; gap: 20px;
            border: 1px solid rgba(255,255,255,0.2); position: relative;
        }
        .map-modal-header {
            font-size: 18px; font-weight: 900; color: #ffffff; display: flex; align-items: center; gap: 10px;
        }
        .map-viewport {
            width: 100%; height: 420px; background-color: #ddd; border-radius: 16px;
            position: relative; overflow: hidden; box-shadow: inset 0 0 15px rgba(0,0,0,0.3);
            border: 4px solid #00bfff;
        }
        #fullLeafletMap, #hydrantsLeafletMap { width: 100%; height: 100%; z-index: 1; }

        .fire-alert-zone {
            position: absolute; top: 120px; left: 50%; transform: translateX(-50%);
            background: rgba(185, 28, 28, 0.85); border: 2px solid #ff4d4d; border-radius: 12px;
            padding: 15px 25px; text-align: center; z-index: 1000; pointer-events: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.6);
        }
        .fire-alert-zone i { font-size: 24px; color: #ffcc00; animation: bounce 1s infinite; }
        .fire-alert-text { font-size: 14px; font-weight: 900; color: #ffffff; letter-spacing: 1px; margin-top: 4px; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }

        .map-bottom-card {
            position: absolute; bottom: 20px; left: 20px; right: 20px;
            background: rgba(240, 240, 240, 0.95); border-radius: 12px; padding: 15px 20px;
            display: flex; justify-content: space-between; align-items: center; z-index: 1000;
            color: #111; box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        }
        .map-info-text { font-size: 12.5px; font-weight: 700; line-height: 1.4; color: #222; }
        .map-info-text span { font-weight: 900; color: #991b1b; }
        .start-nav-btn {
            background-color: #991b1b; color: white; border: none; padding: 10px 22px;
            border-radius: 20px; font-size: 13px; font-weight: 900; cursor: pointer;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3); transition: background 0.2s;
        }
        .start-nav-btn:hover { background-color: #b91c1c; }

        .close-map-btn {
            position: absolute; top: 20px; right: 25px; background: none; border: none;
            color: #fff; font-size: 20px; cursor: pointer; z-index: 1001;
        }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    </style>
</head>
<body>

    <div class="dashboard-container">

        <aside class="sidebar">
            <div>
                <div class="sidebar-header" style="background-color: #e5a49c;">
                    <div style="width: 35px; height: 35px; border-radius: 50%; overflow: hidden; background: #e63900; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <span style="font-weight: 800; font-size: 14px; color: #111;">User Resident Module</span>
                </div>

                <ul class="nav-list" style="list-style: none; padding: 10px 0;">
                    <li class="nav-item" style="position: relative; {{ request()->routeIs('dashboard') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('dashboard'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('dashboard') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('dashboard') ? '800' : '700' }}; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-item" style="position: relative; {{ request()->routeIs('reports*') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('reports*'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('reports') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('reports*') ? '800' : '700' }}; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                            <span>Reports</span>
                        </a>
                    </li>

                    <li class="nav-item" style="position: relative; {{ request()->routeIs('profile*') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('profile*'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('profile') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('profile*') ? '800' : '700' }}; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span>My Profile</span>
                        </a>
                    </li>

                    <li class="nav-item" style="position: relative; {{ request()->routeIs('emergency-contacts*') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('emergency-contacts*'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('emergency-contacts') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('emergency-contacts*') ? '800' : '700' }}; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                            <span>Emergency Contacts</span>
                        </a>
                    </li>

                    <li class="nav-item" style="position: relative; {{ request()->routeIs('safety-status*') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('safety-status*'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('safety-status') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('safety-status*') ? '800' : '700' }}; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                            <span>Safety Status</span>
                        </a>
                    </li>

                    <li class="nav-item active" style="position: relative;">
                        <div class="active-indicator"></div>
                        <a href="{{ route('mapping') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: 800; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36-.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.1V5l6 2.1v11.9z"/></svg>
                            <span>Navigation and Mapping</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div style="padding: 15px 22px;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-title-banner">RESIDENT SAFETY HUB</div>

            <div class="content-area">
                <div class="section-header-title">NAVIGATION AND MAPPING MODULE</div>
                <div style="font-size: 12.5px; color: #f8d7da; font-weight: 600;">
                    Saved Location: {{ $residentAddress }}
                </div>

                <div class="mapping-card-box">
                    <div class="map-graphic-container">
                        <div id="leafletMapThumb"></div>
                    </div>

                    <div class="map-buttons-row">
                        <button type="button" class="map-action-btn" onclick="openViewMapModal()">View Map</button>
                        <button type="button" class="map-action-btn" onclick="openViewHydrantsModal()">View Hydrants</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="map-modal-overlay" id="viewMapModal">
        <div class="map-modal-box">
            <button type="button" class="close-map-btn" onclick="closeViewMapModal()"><i class="fa-solid fa-xmark"></i></button>
            <div class="map-modal-header">
                <i class="fa-solid fa-arrow-right" style="color: #ff4d4d;"></i> VIEW MAP
            </div>
            <div class="map-viewport">
                <div id="fullLeafletMap"></div>
                <div class="fire-alert-zone">
                    <i class="fa-solid fa-fire"></i>
                    <div class="fire-alert-text">FIRE ALERT!!!!</div>
                </div>
                <div class="map-bottom-card">
                    <div class="map-info-text">
                        Nearest Hydrant: <span>120m away</span><br>
                        Safe Zone: <span>Surigao City Hall, 350m away</span>
                    </div>
                    <button type="button" class="start-nav-btn" onclick="startEvacuationNavigation()">Start Navigation</button>
                </div>
            </div>
        </div>
    </div>

    <div class="map-modal-overlay" id="viewHydrantsModal">
        <div class="map-modal-box">
            <button type="button" class="close-map-btn" onclick="closeViewHydrantsModal()"><i class="fa-solid fa-xmark"></i></button>
            <div class="map-modal-header">
                <i class="fa-solid fa-arrow-right" style="color: #ff4d4d;"></i> VIEW HYDRANTS
            </div>
            <div class="map-viewport">
                <div id="hydrantsLeafletMap"></div>
                <div class="map-bottom-card">
                    <div class="map-info-text">
                        Nearest Hydrant: <span>120m away</span><br>
                        Status: <span>Active</span>
                    </div>
                    <button type="button" class="start-nav-btn" onclick="showHydrantDirections()">Get Directions</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const residentCoords = @json($residentCoords ?? [9.7857, 125.4965]);
        const residentAddress = @json($residentAddress ?? 'Barangay Taft Gymnasium');
        const residentName = @json($residentName ?? 'Resident');
        const safeZoneCoords = [9.7885, 125.4982]; // Surigao City Hall area

        const thumbMap = L.map('leafletMapThumb', { zoomControl: false, attributionControl: false }).setView(residentCoords, 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(thumbMap);
        const pinIcon = L.divIcon({
            className: 'custom-pin',
            html: '<div style="background-color: #e74c3c; width: 20px; height: 20px; border-radius: 50%; border: 3px solid #fff; box-shadow: 0 0 8px rgba(0,0,0,0.5);"></div>',
            iconSize: [20, 20], iconAnchor: [10, 10]
        });
        L.marker(residentCoords, { icon: pinIcon }).addTo(thumbMap);

        let fullMap = null;
        let navRouteLine = null;

        function openViewMapModal() {
            document.getElementById('viewMapModal').style.display = 'flex';
            if (!fullMap) {
                setTimeout(() => {
                    fullMap = L.map('fullLeafletMap', { zoomControl: true, attributionControl: false }).setView(residentCoords, 16);
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(fullMap);
                    L.marker(residentCoords, { icon: pinIcon })
                        .addTo(fullMap)
                        .bindPopup(`<b>${residentName}</b><br>${residentAddress}`);
                }, 150);
            } else {
                fullMap.invalidateSize();
            }
        }

        function startEvacuationNavigation() {
            if (!fullMap) return;

            fullMap.setView(safeZoneCoords, 17);

            if (navRouteLine) {
                fullMap.removeLayer(navRouteLine);
            }

            navRouteLine = L.polyline([residentCoords, safeZoneCoords], {
                color: '#e74c3c',
                weight: 6,
                dashArray: '10, 10'
            }).addTo(fullMap);

            const safeIcon = L.divIcon({
                className: 'safe-pin',
                html: '<div style="background-color: #2e7d32; color: #fff; width: 24px; height: 24px; border-radius: 50%; border: 3px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.5);"><i class="fa-solid fa-shield"></i></div>',
                iconSize: [24, 24], iconAnchor: [12, 12]
            });
            L.marker(safeZoneCoords, { icon: safeIcon }).addTo(fullMap)
                .bindPopup("<b>Safe Zone: Surigao City Hall</b><br>350m away").openPopup();
        }

        function closeViewMapModal() {
            document.getElementById('viewMapModal').style.display = 'none';
        }

        let hydrantsMap = null;
        let hydrantMarkers = [];
        let routeLine = null;

        function openViewHydrantsModal() {
            document.getElementById('viewHydrantsModal').style.display = 'flex';
            if (!hydrantsMap) {
                setTimeout(() => {
                    hydrantsMap = L.map('hydrantsLeafletMap', { zoomControl: true, attributionControl: false }).setView(residentCoords, 17);
                    L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(hydrantsMap);

                    const userMarker = L.marker(residentCoords, { icon: pinIcon }).addTo(hydrantsMap);
                    userMarker.bindPopup(`<b>${residentName}</b><br>${residentAddress}`).openPopup();

                    const hydrantIcon = L.divIcon({
                        className: 'hydrant-pin',
                        html: '<div style="color: #e74c3c; font-size: 24px; text-shadow: 0 2px 6px rgba(0,0,0,0.9);"><i class="fa-solid fa-fire-hydrant"></i></div>',
                        iconSize: [24, 24], iconAnchor: [12, 12]
                    });

                    const [baseLat, baseLng] = residentCoords;
                    const hydrantOffsets = [
                        [baseLat + 0.0008, baseLng - 0.0007],
                        [baseLat - 0.0009, baseLng + 0.0007],
                        [baseLat - 0.0015, baseLng - 0.0010],
                        [baseLat + 0.0013, baseLng + 0.0013]
                    ];

                    hydrantOffsets.forEach(pos => {
                        const m = L.marker(pos, { icon: hydrantIcon }).addTo(hydrantsMap);
                        hydrantMarkers.push({ latlng: pos, marker: m });
                    });
                }, 150);
            } else {
                hydrantsMap.invalidateSize();
            }
        }

        function showHydrantDirections() {
            if (!hydrantsMap || hydrantMarkers.length === 0) return;

            const nearest = hydrantMarkers[0];

            hydrantsMap.setView(nearest.latlng, 18);

            if (routeLine) {
                hydrantsMap.removeLayer(routeLine);
            }

            routeLine = L.polyline([residentCoords, nearest.latlng], {
                color: '#ff4d4d',
                weight: 5,
                dashArray: '8, 8'
            }).addTo(hydrantsMap);

            nearest.marker.bindPopup("<b>Nearest Hydrant (120m)</b><br>Status: Active").openPopup();
        }

        function closeViewHydrantsModal() {
            document.getElementById('viewHydrantsModal').style.display = 'none';
        }
    </script>
</body>
</html>