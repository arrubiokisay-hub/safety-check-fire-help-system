<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Safety Check & Fire-Help System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Courier New', Courier, monospace;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('{{ asset('images/background.jpg') }}') no-repeat center bottom / cover;
            position: relative;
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
            font-family: Arial, sans-serif;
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
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto;
            background: #e63900;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        
        .system-title {
            font-family: Georgia, serif;
            font-size: 20px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 25px;
        }

        .section-heading {
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1a1a1a;
            margin-bottom: 25px;
        }

        
        .form-group {
            margin-bottom: 15px;
        }

        .form-input {
            width: 100%;
            padding: 14px 20px;
            border-radius: 25px;
            border: none;
            background-color: #dedede;
            font-family: 'Courier New', Courier, monospace;
            font-size: 15px;
            color: #333333;
            outline: none;
        }

        .form-input::placeholder {
            color: #555555;
        }

        
        .error-box {
            background: #fce8e6;
            color: #b02020;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        
        .btn-submit {
            background-color: #c0292b;
            color: #ffffff;
            border: none;
            padding: 10px 45px;
            border-radius: 20px;
            font-family: Georgia, serif;
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #a02022;
        }

        
        .signup-prompt {
            margin-top: 25px;
            font-family: Georgia, serif;
            font-size: 13px;
            color: #222222;
        }

        .btn-signup {
            display: inline-block;
            margin-top: 10px;
            background-color: #d24d4d;
            color: #ffffff;
            padding: 8px 30px;
            border-radius: 18px;
            text-decoration: none;
            font-family: Georgia, serif;
            font-size: 13px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .btn-signup:hover {
            background-color: #b83d3d;
        }
    </style>
</head>
<body>


    <a href="{{ route('login') }}" class="btn-top-right">Resident Portal</a>

    <div class="login-card">
        
        <div class="logo-wrapper">
            <div class="logo-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Fire System Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            </div>
        </div>

        <h1 class="system-title">Web-Based Safety Check and Fire-Help Request System</h1>
        
        <h2 class="section-heading">ENTER YOUR ADMIN CREDENTIALS</h2>

        
        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        
        <form action="{{ route('admin.login.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="email" name="email" class="form-input" placeholder="Email Address:" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="Password:" required>
            </div>

            <button type="submit" class="btn-submit">Submit</button>
        </form>

        <div class="signup-prompt">
    <p>Don’t have an account yet?</p>
    <a href="{{ route('admin.register') }}" class="btn-signup">Sign up here!</a>
</div>
    </div>

</body>
</html>