<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web-Based Safety Check and Fire-Help Request System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background-image: url('{{ asset('images/background.jpg') }}');
            background-size: cover;
            background-position: center bottom;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px 20px 40px;
        }

        body::before {
            content: '';
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 250px;
            background: linear-gradient(to top, rgba(153, 34, 34, 0.85), transparent);
            pointer-events: none;
            z-index: 0;
        }

        .btn-top-right {
            position: absolute !important;
            top: 20px !important;
            right: 25px !important;
            background-color: #a36b6b !important;
            color: #ffffff !important;
            padding: 8px 18px !important;
            border-radius: 8px !important;
            text-decoration: none !important;
            font-size: 14px !important;
            font-weight: bold !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
            transition: background-color 0.2s;
            z-index: 9999;
        }

        .btn-top-right:hover {
            background-color: #8c5858 !important;
        }

        .login-card {
            width: 100%;
            max-width: 520px;
            text-align: center;
            padding: 20px;
            z-index: 1;
        }

        .logo-wrapper {
            margin-bottom: 15px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: #e63900;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            overflow: hidden;
        }

        .system-title {
            font-size: 20px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 25px;
            white-space: nowrap;
        }

        @media (max-width: 640px) {
            .system-title {
                font-size: 17px;
                white-space: normal;
            }
        }

        .section-heading {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 25px;
            color: #000000;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-input {
            width: 100%;
            padding: 14px 20px;
            background: rgba(224, 224, 224, 0.94);
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 25px;
            font-size: 15px;
            color: #333333;
            outline: none;
        }

        .form-input::placeholder {
            color: #666666;
        }

        .error-box {
            background: #fce8e6;
            color: #b02020;
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }

        .submit-btn {
            display: inline-block;
            min-width: 160px;
            padding: 10px 45px;
            background: #cc2222;
            color: #ffffff;
            border: none;
            border-radius: 20px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            transition: background-color 0.2s;
        }

        .submit-btn:hover {
            background: #aa1111;
        }

        .signup-prompt {
            margin-top: 25px;
            font-size: 14px;
            color: #222222;
        }

        .signup-link {
            display: inline-block;
            margin-top: 10px;
            min-width: 160px;
            padding: 8px 30px;
            background: #cc2222;
            color: #ffffff;
            text-align: center;
            text-decoration: none;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            transition: background-color 0.2s;
        }

        .signup-link:hover {
            background: #aa1111;
        }
    </style>
</head>
<body>

    <a href="{{ route('admin.login') }}" class="btn-top-right">Go to Admin</a>

    <div class="login-card">
        <div class="logo-wrapper">
            <div class="logo-icon">
                <img src="{{ asset('images/logo.png') }}" alt="System Logo" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        </div>

        <h1 class="system-title">Web-Based Safety Check and Fire-Help Request System</h1>

        <h2 class="section-heading">LOG IN</h2>

        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="form-group">
                <input
                    type="text"
                    name="login"
                    class="form-input"
                    placeholder="Phone Number or Email"
                    value="{{ old('login') }}"
                    required
                >
            </div>

            <div class="form-group">
                <input
                    type="password"
                    name="password"
                    class="form-input"
                    placeholder="Password"
                    required
                >
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>

        <div class="signup-prompt">
            <p>Don't have an account yet?</p>
            <a href="{{ route('register') }}" class="signup-link">Sign up here!</a>
        </div>
    </div>

</body>
</html>