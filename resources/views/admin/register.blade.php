<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign Up - Safety Check & Fire-Help System</title>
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

        
        .btn-close {
            position: absolute !important;
            top: 20px !important;
            right: 25px !important;
            width: 36px;
            height: 36px;
            background-color: #2b2b2b !important;
            color: #ffffff !important;
            border-radius: 50% !important;
            text-decoration: none !important;
            font-size: 18px !important;
            font-weight: bold !important;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.3);
            transition: background-color 0.2s;
            z-index: 9999;
        }

        .btn-close:hover {
            background-color: #1a1a1a !important;
        }

        
        .signup-card {
            width: 100%;
            max-width: 520px;
            text-align: center;
            padding: 20px;
            z-index: 1;
        }

        
        .logo-wrapper {
            margin-bottom: 10px;
        }

        .logo-icon {
            width: 60px;
            height: 60px;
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
            font-size: 18px;
            font-weight: bold;
            color: #1a1a1a;
            margin-bottom: 15px;
        }

        .section-heading {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1a1a1a;
            margin-bottom: 20px;
        }

        
        .form-group {
            margin-bottom: 12px;
        }

        .form-input {
            width: 100%;
            padding: 12px 20px;
            border-radius: 25px;
            border: none;
            background-color: #dedede;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: #333333;
            outline: none;
        }

        .form-input::placeholder {
            color: #555555;
        }

        
        .error-box {
            background: #fce8e6;
            color: #b02020;
            padding: 8px;
            border-radius: 8px;
            margin-bottom: 12px;
            font-size: 13px;
        }

        
        .btn-submit {
            background-color: #d24d4d;
            color: #ffffff;
            border: none;
            padding: 8px 35px;
            border-radius: 20px;
            font-family: Georgia, serif;
            font-size: 14px;
            cursor: pointer;
            margin-top: 5px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.3);
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #b83d3d;
        }
    </style>
</head>
<body>

   
    <a href="{{ route('admin.login') }}" class="btn-close" title="Close">&#x2715;</a>

    <div class="signup-card">
        
        <div class="logo-wrapper">
            <div class="logo-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Fire System Logo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
            </div>
        </div>

        <h1 class="system-title">Web-Based Safety Check and Fire-Help Request System</h1>
        
        <h2 class="section-heading">SIGN UP HERE</h2>

        
        @if($errors->any())
            <div class="error-box">
                {{ $errors->first() }}
            </div>
        @endif

        
        <form action="{{ route('admin.register.submit') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" name="name" class="form-input" placeholder="Full Name:" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <input type="email" name="email" class="form-input" placeholder="Email Address:" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <input type="text" name="phone" class="form-input" placeholder="Phone Number:" value="{{ old('phone') }}" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" class="form-input" placeholder="New Password:" required>
            </div>

            <div class="form-group">
                <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm Password:" required>
            </div>

            <button type="submit" class="btn-submit">Sign Up</button>
        </form>
    </div>

</body>
</html>