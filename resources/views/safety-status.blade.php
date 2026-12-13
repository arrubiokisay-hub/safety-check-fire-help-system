<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safety Status & Assistance — Resident Safety Hub</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            width: 100%; max-width: 880px; background-color: rgba(110, 22, 20, 0.78);
            border-radius: 16px; padding: 25px 35px; box-shadow: 0 8px 25px rgba(0, 0, 0, 0.6);
            display: flex; flex-direction: column; gap: 18px; border: 1px solid rgba(255,255,255,0.1);
        }

        .section-header-title { font-size: 16.5px; font-weight: 900; color: #ffffff; letter-spacing: 0.5px; margin-bottom: 2px; }

        .error-alert-box {
            background-color: rgba(153, 27, 27, 0.95);
            border: 1px solid #fca5a5;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            color: #ffffff;
        }

        .error-alert-box ul {
            margin-left: 18px;
            margin-top: 4px;
        }

        .status-option-row { display: flex; align-items: center; gap: 15px; cursor: pointer; }
        .status-btn {
            padding: 6px 20px; border-radius: 20px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            transition: transform 0.2s, opacity 0.2s;
        }
        .status-btn:hover { transform: scale(1.03); }
        .btn-safe { background-color: #2e7d32; color: #ffffff; }
        .btn-help { background-color: #991b1b; color: #ffffff; opacity: 0.65; }
        .btn-help.active { opacity: 1; border: 2px solid #fff; }
        .btn-safe.active { border: 2px solid #fff; }

        .status-desc { font-size: 12px; color: #eaeaea; font-style: italic; font-weight: 600; }

        .inner-form-box {
            background-color: rgba(33, 16, 16, 0.85);
            border-radius: 14px;
            padding: 22px;
            border: 1px solid rgba(255,255,255,0.08);
            box-shadow: inset 0 2px 8px rgba(0,0,0,0.4);
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-label { font-size: 12.5px; font-weight: 800; color: #ffffff; }

        .location-input-wrapper { position: relative; display: flex; align-items: center; }
        .form-input {
            width: 100%; background-color: #2c1616; border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px; padding: 10px 40px 10px 14px; color: #fff; font-size: 13.5px; outline: none;
        }
        .form-input:focus { border-color: #e74c3c; }
        .location-icon-btn { position: absolute; right: 14px; background: none; border: none; color: #aaa; cursor: pointer; }

        .form-textarea {
            width: 100%; background-color: #2c1616; border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px; padding: 10px 14px; color: #fff; font-size: 13.5px; height: 75px; resize: none; outline: none;
        }

        .upload-container { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }
        .upload-box {
            width: 130px; height: 90px; background-color: #2c1616; border: 2px dashed rgba(255,255,255,0.3);
            border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;
            cursor: pointer; text-align: center; padding: 8px; transition: border-color 0.2s; flex-shrink: 0;
        }
        .upload-box:hover { border-color: #e74c3c; }
        .upload-box i { font-size: 18px; color: #ccc; margin-bottom: 4px; }
        .upload-box span { font-size: 9.5px; color: #ccc; line-height: 1.2; font-weight: 600; }

        .preview-thumb-box {
            width: 100px; height: 90px; background-color: #2c1616; border: 1px solid rgba(255,255,255,0.2);
            border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 4px; text-align: center; position: relative; overflow: hidden; flex-shrink: 0;
        }
        .preview-thumb-box img, .preview-thumb-box video {
            width: 100%; height: 100%; object-fit: cover; border-radius: 6px; display: block;
        }

        .delete-thumb-btn {
            position: absolute; top: 4px; right: 4px; background: rgba(0, 0, 0, 0.7); color: #ff4d4d;
            border: none; border-radius: 50%; width: 22px; height: 22px; font-size: 11px;
            display: flex; align-items: center; justify-content: center; cursor: pointer; transition: background 0.2s;
            z-index: 2;
        }
        .delete-thumb-btn:hover { background: #991b1b; color: #fff; }

        .submit-btn {
            background-color: #991b1b; color: white; border: none; padding: 10px 24px;
            border-radius: 18px; font-size: 13px; font-weight: 900; cursor: pointer;
            align-self: flex-end; box-shadow: 0 4px 12px rgba(0,0,0,0.4); transition: background 0.2s;
        }
        .submit-btn:hover { background-color: #b91c1c; }

        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background-color: rgba(0, 0, 0, 0.75); display: flex; align-items: center; justify-content: center;
            z-index: 1000; animation: fadeIn 0.2s ease-in-out;
        }
        .modal-box {
            background-color: #1f1f1f; border: 2px solid #2e7d32; border-radius: 16px;
            padding: 30px 40px; text-align: center; max-width: 420px; width: 90%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.8); display: flex; flex-direction: column; align-items: center; gap: 15px;
            animation: scaleUp 0.2s ease-in-out;
        }
        .modal-icon {
            width: 60px; height: 60px; background-color: rgba(46, 125, 50, 0.2); color: #2e7d32;
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px;
        }
        .modal-title { font-size: 18px; font-weight: 900; color: #ffffff; }
        .modal-message { font-size: 13.5px; color: #cfcfcf; line-height: 1.4; }
        .modal-close-btn {
            background-color: #2e7d32; color: white; border: none; padding: 8px 24px;
            border-radius: 12px; font-size: 13px; font-weight: 800; cursor: pointer; transition: background 0.2s;
            margin-top: 5px;
        }
        .modal-close-btn:hover { background-color: #388e3c; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes scaleUp { from { transform: scale(0.85); } to { transform: scale(1); } }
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

                    <li class="nav-item active" style="position: relative;">
                        <div class="active-indicator"></div>
                        <a href="{{ route('safety-status') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: 800; font-size: 14px;">
                            <svg style="width: 18px; height: 18px; fill: currentColor;" viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                            <span>Safety Status</span>
                        </a>
                    </li>

                    <li class="nav-item" style="position: relative; {{ request()->routeIs('mapping*') ? 'background-color: #b5b5b5;' : '' }}">
                        @if(request()->routeIs('mapping*'))
                            <div style="position: absolute; left: 0; top: 0; bottom: 0; width: 5px; background-color: #cc2222;"></div>
                        @endif
                        <a href="{{ route('mapping') }}" style="display: flex; align-items: center; gap: 14px; padding: 14px 22px; color: #111; text-decoration: none; font-weight: {{ request()->routeIs('mapping*') ? '800' : '700' }}; font-size: 14px;">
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
                <div class="section-header-title">RESIDENT SAFETY HUB — STATUS & ASSISTANCE</div>

                @if ($errors->any())
                    <div class="error-alert-box">
                        <strong>Please fix the following before submitting:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div class="modal-overlay" id="successModal">
                        <div class="modal-box">
                            <div class="modal-icon">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div class="modal-title">Request Submitted!</div>
                            <div class="modal-message">{{ session('success') }}</div>
                            <button type="button" class="modal-close-btn" onclick="closeSuccessModal()">OK</button>
                        </div>
                    </div>
                @endif

                <form id="safetyStatusForm" action="{{ route('safety-status.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="status_type" id="statusTypeInput" value="{{ old('status_type', 'SAFE') }}">

                    <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 16px;">
                        <div class="status-option-row" onclick="setStatus('SAFE')">
                            <button type="button" class="status-btn btn-safe {{ old('status_type', 'SAFE') === 'SAFE' ? 'active' : '' }}" id="safeBtn">
                                <i class="fa-solid fa-shield-halved"></i> I AM SAFE
                            </button>
                            <span class="status-desc" id="safeDesc" style="{{ old('status_type', 'SAFE') === 'SAFE' ? '' : 'display: none;' }}">Your status is currently set to Safe. Emergency responders and family will see you are clear.</span>
                        </div>

                        <div class="status-option-row" onclick="setStatus('HELP')">
                            <button type="button" class="status-btn btn-help {{ old('status_type') === 'HELP' ? 'active' : '' }}" id="helpBtn">
                                <i class="fa-solid fa-triangle-exclamation"></i> I NEED HELP
                            </button>
                            <span class="status-desc" id="helpDesc" style="{{ old('status_type') === 'HELP' ? '' : 'display: none;' }}">Emergency alert! This will dispatch immediate assistance to your location.</span>
                        </div>
                    </div>

                    <div class="inner-form-box">
                        <div class="form-group">
                            <label class="form-label">Address / Location</label>
                            <div class="location-input-wrapper">
                                <input type="text" name="location" id="safetyLocationInput" class="form-input" value="{{ old('location', auth()->user()->address ?? '') }}" placeholder="e.g., Near Boulevard Tyanggehan" required>
                                <button type="button" class="location-icon-btn" onclick="document.getElementById('safetyLocationInput').focus()" title="Edit Location"><i class="fa-solid fa-pen"></i></button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Details</label>
                            <textarea name="details" class="form-textarea" placeholder="Provide additional information about your situation...">{{ old('details') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Attach Precise Fire-Help Visual Media (Photos/Videos — up to 3 files)</label>
                            <div class="upload-container">
                                <label for="mediaInput" class="upload-box">
                                    <i class="fa-solid fa-camera"></i>
                                    <span>Attach Visual Media (JPG, PNG, WEBP, MP4, MOV)</span>
                                </label>
                                <input type="file" name="media[]" id="mediaInput" accept="image/jpeg,image/png,image/webp,video/mp4,video/quicktime" multiple style="display: none;" onchange="previewFiles(this)">

                                @for ($i = 0; $i < 3; $i++)
                                    <div class="preview-thumb-box" id="thumb-slot-{{ $i }}" style="display: none;">
                                        <div id="media-preview-content-{{ $i }}" style="width: 100%; height: 100%;"></div>
                                        <button type="button" class="delete-thumb-btn" onclick="removePhoto({{ $i }})" title="Remove Media"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 15px;">
                        <button type="submit" class="submit-btn">Submit Request</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <script>
        let accumulatedFiles = [];

        function setStatus(type) {
            document.getElementById('statusTypeInput').value = type;
            const safeBtn = document.getElementById('safeBtn');
            const helpBtn = document.getElementById('helpBtn');
            const safeDesc = document.getElementById('safeDesc');
            const helpDesc = document.getElementById('helpDesc');

            if (type === 'SAFE') {
                safeBtn.classList.add('active');
                helpBtn.classList.remove('active');
                safeDesc.style.display = 'inline';
                helpDesc.style.display = 'none';
            } else {
                helpBtn.classList.add('active');
                safeBtn.classList.remove('active');
                helpDesc.style.display = 'inline';
                safeDesc.style.display = 'none';
            }
        }

        function closeSuccessModal() {
            const modal = document.getElementById('successModal');
            if (modal) {
                modal.style.display = 'none';
            }
        }

        function previewFiles(input) {
            if (input.files && input.files.length > 0) {
                for (let i = 0; i < input.files.length; i++) {
                    if (accumulatedFiles.length < 3) {
                        accumulatedFiles.push(input.files[i]);
                    }
                }
                syncFileInput();
                renderPreviews();
            }
            input.value = '';
        }

        function removePhoto(index) {
            accumulatedFiles.splice(index, 1);
            syncFileInput();
            renderPreviews();
        }

        function syncFileInput() {
            const input = document.getElementById('mediaInput');
            if (typeof DataTransfer !== 'undefined') {
                const dataTransfer = new DataTransfer();
                accumulatedFiles.forEach(file => dataTransfer.items.add(file));
                input.files = dataTransfer.files;
            }
        }

        function renderPreviews() {
            for (let i = 0; i < 3; i++) {
                document.getElementById('thumb-slot-' + i).style.display = 'none';
                document.getElementById('media-preview-content-' + i).innerHTML = '';
            }

            accumulatedFiles.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const slot = document.getElementById('thumb-slot-' + index);
                    const container = document.getElementById('media-preview-content-' + index);
                    if (file.type.startsWith('video/')) {
                        container.innerHTML = `<video src="${e.target.result}" muted playsinline></video>`;
                    } else {
                        container.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    }
                    slot.style.display = 'flex';
                };
                reader.readAsDataURL(file);
            });
        }

        // Fallback if browser blocks programmatic FileList assignment on <input type="file">
        document.getElementById('safetyStatusForm').addEventListener('submit', async function (e) {
            const input = document.getElementById('mediaInput');
            if (accumulatedFiles.length > 0 && (!input.files || input.files.length === 0)) {
                e.preventDefault();
                const formData = new FormData(this);
                formData.delete('media[]');
                accumulatedFiles.forEach(file => formData.append('media[]', file));

                const response = await fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    redirect: 'follow'
                });

                if (response.redirected) {
                    window.location.href = response.url;
                } else {
                    window.location.reload();
                }
            }
        });
    </script>
</body>
</html>