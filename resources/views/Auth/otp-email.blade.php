<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
       :root{
            --primary-green: #12c766;
            --primary-green-dark: #0ea85a;
            --bg-white: #ffffff;
            --bg-light-gray: #f0f0f0;
            --bg-light: #f5f5f5;
            --bg-black: #000000;
            --text-black: #000000;
            --text-light-gray: #999999;
            --text-dark: #333333;
            --text-gray: #666666;
            --text-red: #ff6b6b;
            --box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            padding: 20px;
        }

        .email-container {
            background-color: var(--bg-white);
            border-radius: 8px;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: var(--box-shadow);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--text-dark);
            margin: 0;
        }

        .content {
            text-align: center;
        }

        .content p {
            color: var(--text-gray);
            line-height: 1.6;
        }

        .otp-box {
            background-color: var(--bg-light-gray);
            border: 2px solid var(--text-dark);
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }

        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: var(--text-black);
            letter-spacing: 5px;
        }

        .expiry {
            color: var(--text-red);
            font-weight: bold;
            margin-top: 15px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: var(--text-light-gray);
            font-size: 12px;
            border-top: 1px solid var(--bg-light-gray);
            padding-top: 15px;
        }

        /* Responsive adjustments */
        @media (max-width: 900px) {
            .email-container {
                padding: 28px;
                max-width: 90%;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 16px;
            }

            .email-container {
                padding: 24px;
                border-radius: 8px;
            }

            .header h1 {
                font-size: 24px;
            }

            .content p {
                font-size: 15px;
            }

            .otp-box {
                padding: 18px;
                margin: 18px 0;
            }

            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
            }

            .expiry {
                font-size: 13px;
            }

            .footer {
                margin-top: 24px;
                padding-top: 12px;
                font-size: 11px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 12px;
                background-color: var(--bg-white);
            }

            .email-container {
                padding: 20px;
                border-radius: 6px;
                max-width: 100%;
                box-shadow: 0 1px 5px rgba(0,0,0,0.08);
            }

            .header {
                margin-bottom: 20px;
            }

            .header h1 {
                font-size: 22px;
                margin: 0;
            }

            .content p {
                font-size: 14px;
                margin: 10px 0;
                line-height: 1.5;
            }

            .otp-box {
                padding: 16px;
                margin: 16px 0;
                border-radius: 6px;
            }

            .otp-code {
                font-size: 26px;
                letter-spacing: 3px;
            }

            .expiry {
                font-size: 12px;
                margin-top: 12px;
            }

            .footer {
                margin-top: 20px;
                padding-top: 10px;
                font-size: 10px;
            }
        }

        @media (max-width: 360px) {
            .email-container {
                padding: 16px;
            }

            .header h1 {
                font-size: 20px;
            }

            .content p {
                font-size: 13px;
            }

            .otp-box {
                padding: 14px;
                margin: 14px 0;
            }

            .otp-code {
                font-size: 24px;
                letter-spacing: 2px;
            }

            .expiry {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Password Reset OTP</h1>
        </div>

        <div class="content">
            <p>Hello,</p>
            <p>You requested to reset your password. Use the OTP code below to verify your identity:</p>

            <div class="otp-box">
                <div class="otp-code">{{ $otp }}</div>
            </div>

            <div class="expiry">
                ⏱️ This OTP is valid for 10 minutes only
            </div>

            <p style="margin-top: 20px;">If you did not request this, please ignore this email.</p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Deal-Buddy. All rights reserved.</p>
        </div>
    </div>
</body>
</html>