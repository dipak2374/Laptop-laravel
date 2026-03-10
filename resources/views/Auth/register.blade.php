<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
         :root {
            --green-primary: #12c766;
            --green-dark: #0ea85a;
            --accent-yellow: #fff400;
            --text-white: #ffffff;
            --text-black: #000000;
            --text-gray: #999999;
            --bg-page: #b6b5b59f;
            --bg-card: #ffffff;
            --border-light: #dddddd;
            --shadow-card: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--bg-page);
        }

        .login-box {
            background: var(--bg-card);
            padding: 40px 35px;
            border-radius: 18px;
            width: 380px;
            box-shadow: var(--shadow-card);
            text-align: center;
        }

        .login-box h2 {
            font-size: 28px;
            color: var(--green-dark);
        }

        .login-box p {
            margin: 10px 0 25px;
            color: var(--green-dark);
            font-size: 14px;
        }

        .input-box {
            position: relative;
            margin-bottom: 18px;
        }

        .input-box i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: var(--green-primary);
        }

        .input-box input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border-radius: 30px;
            border: 1px solid var(--border-light);
            outline: none;
            font-size: 14px;
        }

        .input-box input:focus {
            border-color: var(--green-primary);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: var(--green-primary);
            color: var(--text-white);
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .login-btn:hover {
            color: var(--text-black);
            background: var(--accent-yellow);
        }

        .login-footer {
            margin-top: 15px;
        }

        .login-footer a {
            font-size: 13px;
            color: var(--green-dark);
            text-decoration: none;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }

        .login-footer p {
            color: var(--text-black);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-box {
                width: 90%;
                max-width: 360px;
                padding: 32px 28px;
            }

            .login-box h2 {
                font-size: 24px;
            }

            .login-box p {
                font-size: 13px;
                margin: 8px 0 20px;
            }

            .input-box {
                margin-bottom: 15px;
            }

            .input-box input,
            .input-box input[type="file"] {
                padding: 11px 12px 11px 38px;
                font-size: 13px;
            }

            .login-btn {
                padding: 11px;
                font-size: 14px;
                margin-top: 8px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 20px;
                height: auto;
                min-height: 100vh;
            }

            .login-box {
                width: 100%;
                padding: 28px 22px;
                border-radius: 15px;
            }

            .login-box h2 {
                font-size: 22px;
            }

            .login-box p {
                font-size: 12px;
                margin: 6px 0 18px;
            }

            .input-box {
                margin-bottom: 14px;
            }

            .input-box i {
                font-size: 14px;
            }

            .input-box input {
                padding: 10px 11px 10px 36px;
                font-size: 13px;
                border-radius: 25px;
            }

            .input-box input[type="file"] {
                padding: 5px 10px 5px 36px;
            }

            .login-btn {
                padding: 10px;
                font-size: 13px;
                margin-top: 6px;
                border-radius: 25px;
            }

            .login-footer {
                margin-top: 12px;
            }

            .login-footer p {
                font-size: 11px;
            }

            .login-footer a {
                font-size: 12px;
            }
        }

        @media (max-width: 360px) {
            .login-box {
                padding: 24px 18px;
                border-radius: 12px;
            }

            .login-box h2 {
                font-size: 20px;
            }

            .login-box p {
                font-size: 11px;
            }

            .input-box input {
                padding: 9px 10px 9px 34px;
                font-size: 12px;
            }

            .login-btn {
                padding: 9px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
<section class="login-container">
    <div class="login-box">
        <h2>Register</h2>
        <p>Create your new account</p>

        @if($errors->any())
            <div style="background: #fee; border: 1px solid #fcc; border-radius: 5px; padding: 10px; margin-bottom: 15px; color: #c33; font-size: 13px;">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <div class="input-box">
                <i class="fas fa-user"></i>
                <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
                @error('name') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="input-box">
                <i class="fas fa-phone"></i>
                <input type="text" name="number" placeholder="Mobile Number" value="{{ old('number') }}" required>
                @error('number') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="input-box">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
                @error('email') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
                @error('password') <small style="color: red;">{{ $message }}</small> @enderror
            </div>

            <div class="input-box">
                <i class="fas fa-lock"></i>
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>

            <div class="input-box" style="padding:6px 14px 6px 42px;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-image"></i>
                <input type="file" name="avatar" accept="image/*">
                @error('avatar') <small style="color: red; display:block;">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="login-btn">Register</button>

            <div class="login-footer">
                <p style="font-size:13px;">
                    Already have an account?
                    <a href="{{ route('login') }}">Login</a>
                </p>
            </div>
        </form>
    </div>
</section>
</body>
</html>