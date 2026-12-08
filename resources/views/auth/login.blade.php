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
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            position: relative;
            padding-bottom: 40px;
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

        .logo-placeholder {
            margin-top: 40px;
            margin-bottom: 15px;
            z-index: 1;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: #e63900;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 35px;
            margin: 0 auto;
        }

        .system-title {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #222;
            margin-bottom: 40px;
            z-index: 1;
            padding: 0 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            z-index: 1;
            padding: 0 20px;
        }

        .login-heading {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 25px;
            color: #000;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-input {
            width: 100%;
            padding: 14px 20px;
            background: rgba(224, 224, 224, 0.9);
            border: none;
            border-radius: 25px;
            font-size: 16px;
            color: #333;
            outline: none;
        }

        .form-input::placeholder {
            color: #777;
        }

        .submit-btn {
            display: block;
            width: 160px;
            padding: 10px;
            background: #cc2222;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            cursor: pointer;
            margin: 15px auto 25px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .submit-btn:hover {
            background: #aa1111;
        }

        .signup-text {
            text-align: center;
            font-size: 15px;
            color: #333;
            margin-bottom: 12px;
        }

        .signup-link {
            display: block;
            width: 160px;
            padding: 8px;
            background: #cc2222;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 20px;
            font-size: 15px;
            margin: 0 auto;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .signup-link:hover {
            background: #aa1111;
        }

        .error-box {
            background: #fce8e6;
            color: #b02020;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

    <a href="{{ route('admin.login') }}" style="position: absolute !important; top: 20px !important; right: 25px !important; background-color: #a36b6b !important; color: #ffffff !important; padding: 8px 18px !important; border-radius: 8px !important; text-decoration: none !important; font-size: 14px !important; font-weight: bold !important; box-shadow: 0 2px 4px rgba(0,0,0,0.2); z-index: 9999; display: inline-block;">Go to Admin</a>

    <div class="logo-placeholder">
        <div class="logo-icon">
            <img src="{{ asset('images/logo.png') }}" alt="System Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
        </div>
    </div>

    <h1 class="system-title">Web-Based Safety Check and Fire-Help Request System</h1>

    <div class="login-container">
        <h2 class="login-heading">LOG IN</h2>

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
                    name="phone"
                    class="form-input"
                    placeholder="Phone Number (09XXXXXXXXX)"
                    value="{{ old('phone') }}"
                    inputmode="numeric"
                    pattern="09[0-9]{9}"
                    maxlength="11"
                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 11)"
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

        <p class="signup-text">Don't have an account yet?</p>
        <a href="{{ route('register') }}" class="signup-link">Sign up here!</a>
    </div>

</body>
</html>