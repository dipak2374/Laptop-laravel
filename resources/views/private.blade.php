@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Private</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #12c766;
            --text-dark: #333333;
            --text-muted: #666666;
            --bg-light: #f9f9f9;
            --border-light: #eeeeee;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            background: var(--bg-light);
            line-height: 1.6;
        }

        .private-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .private-hero {
            margin-top: 30px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary);
        }

        .private-hero h1 {
            font-weight: 700;
            color: var(--text-dark);
        }

        .private-text {
            margin-bottom: 30px;
            padding: 20px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .private-text h3 {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
            margin-top: 0;
        }

        .private-text p {
            font-size: 16px;
            color: var(--text-muted);
            margin-bottom: 10px;
            line-height: 1.7;
        }

        .point {
            margin-left: 30px;
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        @media (max-width: 900px) {
            .private-container {
                padding: 30px 18px;
            }

            .private-hero {
                margin-top: 20px;
                margin-bottom: 30px;
            }

            .private-hero h1 {
                font-size: 40px;
            }
        }

        @media (max-width: 768px) {
            .private-container {
                padding: 24px 16px;
            }

            .private-hero {
                margin-bottom: 25px;
                padding-bottom: 16px;
            }

            .private-hero h1 {
                font-size: 32px;
            }

            .private-text {
                margin-bottom: 20px;
                padding: 16px;
            }

            .private-text h3 {
                font-size: 20px;
                margin-bottom: 12px;
            }

            .private-text p {
                font-size: 15px;
            }

            .point {
                margin-left: 24px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            .private-container {
                padding: 20px 14px;
            }

            .private-hero {
                margin-top: 16px;
                margin-bottom: 20px;
            }

            .private-hero h1 {
                font-size: 26px;
            }

            .private-text {
                margin-bottom: 16px;
                padding: 14px;
                border-radius: 10px;
            }

            .private-text h3 {
                font-size: 18px;
                margin-bottom: 10px;
            }

            .private-text p {
                font-size: 14px;
                margin-bottom: 8px;
            }

            .point {
                margin-left: 20px;
                font-size: 13px;
                margin-bottom: 6px;
            }
        }

        @media (max-width: 360px) {
            .private-container {
                padding: 16px 12px;
            }

            .private-hero h1 {
                font-size: 22px;
            }

            .private-text {
                padding: 12px;
                margin-bottom: 14px;
            }

            .private-text h3 {
                font-size: 16px;
            }

            .private-text p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="private-container">
        <div class="private-hero">
            <h1>Privacy Policy</h1>
        </div>
        <div class="private-text">
            <p>This Privacy Policy explains how information is collected and used on the Deal-buddy website. This website has been developed as part of a college project and is intended only for educational and academic purposes.</p>
        </div>
        <div class="private-text">
            <h3>Information Collection</h3>
            <p>The website may collect basic user information such as name, email address, and messages when users submit details through the contact form. No sensitive personal information is collected.</p>
        </div>
        <div class="private-text">
            <h3>Use of Information</h3>
            <p>The collected information is used only to:</p>
            <p class="point">&#9679; Respond to user queries</p>
            <p class="point">&#9679; Improve website content and functionality</p>
            <p class="point">&#9679; Analyze user interaction for academic learning</p>
            <p>The information collected is not shared, sold, or distributed to any third party.</p>
        </div>

        <div class="private-text">
            <h3>Cookies</h3>
            <p>This website may use basic cookies to improve user experience. Cookies do not collect personal or sensitive data.</p>
        </div>
        <div class="private-text">
            <h3>Data Security</h3>
            <p>Reasonable measures are taken to protect user information. However, since this website is a college project, complete data security cannot be guaranteed.</p>
        </div>
        <div class="private-text">
            <h3>External Links</h3>
            <p>The website may contain links to external websites for reference purposes. We are not responsible for the privacy practices or content of those websites.</p>
        </div>
        <div class="private-text">
            <h3>Changes to Policy</h3>
            <p>This Privacy Policy may be updated as required for project improvement or academic purposes. Any changes will be updated on this page.</p>
        </div>
        <div class="private-text">
            <h3>Contact Information</h3>
            <p>If you have any questions regarding this Privacy Policy, you may contact us at:</p>
        </div>
    </div>
</body>
</html>

@include('layout.footer')