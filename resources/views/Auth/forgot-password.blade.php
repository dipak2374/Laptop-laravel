<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
       :root {
            --primary-green: #12c766;
            --primary-green-dark: #0ea85a;
            --primary-green-light: #e9f9f1;
            --accent-yellow: #fff400;
            --text-black: #000000;
            --text-dark: #333333;
            --text-gray: #999999;
            --text-white: #ffffff;
            --bg-page: #b6b5b59f;
            --bg-white: #ffffff;
            --border-light: #dddddd;
            --border-focus: #12c722;
            --error-bg: #ffeeee;
            --error-border: #ffcccc;
            --error-text: #cc3333;
            --success-bg: #eeffee;
            --success-border: #ccffcc;
            --success-text: #33cc33;
            --box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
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
            background: var(--bg-white);
            padding: 40px 35px;
            border-radius: 18px;
            width: 380px;
            box-shadow: var(--box-shadow);
            text-align: center;
        }

        .login-box h2 {
            font-size: 28px;
            color: var(--primary-green-dark);
        }

        .login-box p {
            margin: 10px 0 25px;
            color: var(--primary-green-dark);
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
            color: var(--text-gray);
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
            border-color: var(--border-focus);
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: var(--primary-green);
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

        .login-footer p{
            color: var(--text-black);
        }

        .login-footer a {
            font-size: 13px;
            color: var(--primary-green-dark);
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 5px;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 13px;
        }

        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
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

            .input-box input {
                padding: 11px 12px 11px 38px;
                font-size: 13px;
            }

            .login-btn {
                padding: 11px;
                font-size: 14px;
                margin-top: 8px;
            }

            .alert {
                padding: 8px;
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

            .alert {
                padding: 8px;
                font-size: 12px;
                margin-bottom: 12px;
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
            <h2>Forgot Password</h2>
            <p>Enter your email to receive an OTP</p>

            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('send.otp') }}">
                @csrf

                <!-- Email -->
                <div class="input-box">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') ?? request('email') }}" required>
                    @error('email') <small style="color: red;">{{ $message }}</small> @enderror
                </div>

                <!-- Button -->
                <button type="submit" class="login-btn">Send OTP</button>

                <!-- Footer -->
                <div class="login-footer">
                    <p style="font-size:13px;">
                        Remember your password?
                        <a href="{{ route('login') }}">Login</a>
                    </p>
                </div>
            </form>
        </div>
    </section>
</body>
</html>