@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms</title>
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

        .terms-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .terms-hero {
            margin-top: 30px;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary);
        }

        .terms-group {
            margin-bottom: 30px;
            padding: 20px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .terms-group h3 {
            font-size: 24px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 15px;
            margin-top: 0;
        }

        .terms-group p {
            font-size: 16px;
            color: var(--text-muted);
            margin-bottom: 12px;
            line-height: 1.7;
        }

        /* Responsive adjustments */
        @media (max-width: 900px) {
            .terms-container {
                padding: 30px 18px;
            }

            .terms-container h1 {
                font-size: 40px;
            }
        }

        @media (max-width: 768px) {
            .terms-container {
                padding: 24px 16px;
            }

            .terms-container h1 {
                font-size: 32px;
                margin-bottom: 18px;
                padding-bottom: 16px;
            }

            .terms-group {
                margin-bottom: 20px;
                padding: 16px;
            }

            .terms-group h3 {
                font-size: 20px;
                margin-bottom: 12px;
            }

            .terms-group p {
                font-size: 15px;
                margin-bottom: 10px;
            }
        }

        @media (max-width: 480px) {
            .terms-container {
                padding: 20px 14px;
            }

            .terms-container h1 {
                font-size: 26px;
            }

            .terms-group {
                margin-bottom: 16px;
                padding: 14px;
                border-radius: 10px;
            }

            .terms-group h3 {
                font-size: 18px;
                margin-bottom: 10px;
            }

            .terms-group p {
                font-size: 14px;
                margin-bottom: 8px;
            }
        }

        @media (max-width: 360px) {
            .terms-container {
                padding: 16px 12px;
            }

            .terms-container h1 {
                font-size: 22px;
            }

            .terms-group {
                padding: 12px;
                margin-bottom: 14px;
            }

            .terms-group h3 {
                font-size: 16px;
            }

            .terms-group p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <div class="terms-container">
        <div class="terms-hero">
            <h1>Terms of Use</h1>
        </div>
        <div class="terms-group">
            <p>These Terms of Use outline the rules and guidelines for accessing and using the LaptopZone website. This website has been developed as part of an academic project and is intended solely for educational and informational purposes.</p>
            <p>By using this website, you agree to follow and be bound by these Terms of Use.</p>
        </div>
        <div class="terms-group">
            <h3>Purpose of the Website</h3>
            <p>LaptopZone is created to demonstrate web development concepts and to provide general information about laptops. The content on this website is meant for learning and reference purposes only and should not be considered professional, technical, or commercial advice.</p>
        </div>
        <div class="terms-group">
            <h3>Use of Content</h3>
            <p>All content available on this website, including text, layout, design, and structure, is part of an academic project. Users are allowed to view and use the content for personal and educational purposes only. Reproduction, modification, or redistribution of any content for commercial purposes is strictly prohibited.</p>
        </div>
        <div class="terms-group">
            <h3>Accuracy of Information</h3>
            <p>Reasonable efforts have been made to ensure that the information provided on this website is accurate and up to date. However, no guarantee is given regarding the completeness, reliability, or accuracy of the content. The website developers are not responsible for any errors or omissions.</p>
        </div>
        <div class="terms-group">
            <h3>User Responsibilities</h3>
            <p>Users are expected to use the website responsibly and ethically. Any attempt to misuse the website, disrupt its functionality, or access restricted areas is strictly prohibited.</p>
        </div>
        <div class="terms-group">
            <h3>Limitation of Liability</h3>
            <p>The developers of this website shall not be held responsible for any direct or indirect loss, damage, or inconvenience caused by the use of this website or reliance on its content.</p>
        </div>
        <div class="terms-group">
            <h3>External Links</h3>
            <p>This website may contain links to external websites for reference purposes. These links are provided for user convenience only. We do not have control over the content or policies of external websites and are not responsible for them.</p>
        </div>
        <div class="terms-group">
            <h3>Modifications to Terms</h3>
            <p>The Terms of Use may be updated or modified at any time to reflect improvements or changes to the project. Any updates will be posted on this page.</p>
        </div>
        <div class="terms-group">
            <h3>Governing Guidelines</h3>
            <p>These terms are applicable only within the scope of this academic project and are governed by general ethical and academic usage guidelines.</p>
        </div>
    </div>
</body>
</html>

@include('layout.footer')