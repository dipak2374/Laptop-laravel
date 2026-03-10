<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #12c766;
            --primary-dark: #0ea85a;
            --primary-light: #e9f9f1;
            --accent: #fff400;
            --text-black: #000000;
            --text-white: #ffffff;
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
            width: 360px;
            box-shadow: var(--shadow-card);
            text-align: center;
        }

        .login-box h2 {
            font-size: 28px;
            color: var(--primary-dark);
        }

        .login-box p {
            margin: 10px 0 25px;
            color: var(--primary-dark);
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
            color: var(--primary);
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
            border-color: var(--primary-dark);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: var(--primary);
            color: var(--text-white);
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .login-btn:hover {
            color: var(--text-black);
            background: var(--accent);
        }

        .login-footer {
            margin-top: 15px;
        }

        .login-footer a {
            font-size: 13px;
            color: var(--primary-dark);
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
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

            .input-box input {
                padding: 11px 12px 11px 38px;
                font-size: 13px;
            }

            .login-btn {
                padding: 11px;
                font-size: 14px;
                margin-top: 8px;
            }

            .login-footer a {
                font-size: 12px;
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

            .login-btn {
                padding: 10px;
                font-size: 13px;
                margin-top: 6px;
                border-radius: 25px;
            }

            .login-footer {
                margin-top: 12px;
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
            <h2>Login</h2>
            <p>Please login to your account</p>

            @if($errors->any())
                <div style="background: #fee; border: 1px solid #fcc; border-radius: 5px; padding: 10px; margin-bottom: 15px; color: #c33; font-size: 13px;">
                    @foreach($errors->all() as $error)
                        <p style="margin: 5px 0;">• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @if(session('success'))
                <div style="background: #efe; border: 1px solid #cfc; border-radius: 5px; padding: 10px; margin-bottom: 15px; color: #3c3; font-size: 13px;">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <!-- Email -->
                <div class="input-box">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
                    @error('email') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <!-- Password -->
                <div class="input-box">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                    @error('password') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <!-- Button -->
                <button type="submit" class="login-btn">Login</button>

                <!-- Extra -->
                <div class="login-footer">
                    <a href="{{ route('register') }}">Create an account</a>
                    <br>
                    <a href="{{ route('forgot.password') }}">Forgot Password?</a>
                    <br>
                </div>
            </form>
        </div>
    </section>
</body>
</html>