@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #12c766;
            --hero-bg: #c7c7c7;
            --page-bg: #f9fafb;
            --card-bg: #ffffff;
            --text-white: #ffffff;
            --text-dark: #333333;
            --text-muted: #666666;
            --shadow-normal: 0 12px 30px rgba(0,0,0,0.08);
        }

            /* body{
                background: var(--page-bg);
                color: var(--text-dark);
            } */

        .about-hero {
            background: var(--hero-bg);
            color: var(--text-white);
            text-align: center;
            padding: 80px 20px;
            background-attachment: fixed;
        }

        .about-hero h1 {
            font-size: 40px;
            font-weight: 600;
            margin: 0;
        }
        
        .about-hero p {
            margin-top: 10px;
            font-size: 16px;
            color: var(--text-white);
        }

        .about-section {
            max-width: 1100px;
            margin: 70px auto;
            padding: 0 20px;
        }

        .about-text h2 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .about-text p {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .about-boxes {
            margin-top: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .box {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 18px;
            box-shadow: var(--shadow-normal);
            transition: 0.3s;
        }

        .box:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.12);
        }

        .box h3 {
            font-size: 18px;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: 600;
        }

        .box p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .about-hero {
                padding: 60px 20px;
            }

            .about-hero h1 {
                font-size: 32px;
            }

            .about-hero p {
                font-size: 15px;
            }

            .about-section {
                margin: 50px auto;
                padding: 0 15px;
            }

            .about-text h2 {
                font-size: 24px;
                margin-bottom: 12px;
            }

            .about-text p {
                font-size: 14px;
                margin-bottom: 12px;
                line-height: 1.6;
            }

            .about-boxes {
                margin-top: 35px;
                gap: 20px;
            }

            .box {
                padding: 20px;
                border-radius: 14px;
            }

            .box h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .box p {
                font-size: 13px;
                line-height: 1.5;
            }
        }

        @media (max-width: 480px) {
            .about-hero {
                padding: 50px 20px;
            }

            .about-hero h1 {
                font-size: 26px;
            }

            .about-hero p {
                font-size: 14px;
                margin-top: 8px;
            }

            .about-section {
                margin: 40px auto;
                padding: 0 15px;
            }

            .about-text h2 {
                font-size: 21px;
                margin-bottom: 12px;
            }

            .about-text p {
                font-size: 13px;
                margin-bottom: 12px;
                line-height: 1.6;
            }

            .about-boxes {
                grid-template-columns: 1fr;
                margin-top: 30px;
                gap: 15px;
            }

            .box {
                padding: 18px;
                border-radius: 12px;
            }

            .box:hover {
                transform: translateY(-4px);
            }

            .box h3 {
                font-size: 15px;
                margin-bottom: 8px;
            }

            .box p {
                font-size: 12px;
                line-height: 1.5;
            }
        }

        @media (max-width: 360px) {
            .about-hero {
                padding: 40px 15px;
            }

            .about-hero h1 {
                font-size: 24px;
            }

            .about-hero p {
                font-size: 13px;
            }

            .about-section {
                margin: 30px auto;
                padding: 0 12px;
            }

            .about-text h2 {
                font-size: 19px;
                margin-bottom: 10px;
            }

            .about-text p {
                font-size: 12px;
                margin-bottom: 10px;
                line-height: 1.5;
            }

            .about-boxes {
                margin-top: 25px;
                gap: 12px;
            }

            .box {
                padding: 15px;
                border-radius: 10px;
            }

            .box h3 {
                font-size: 14px;
                margin-bottom: 6px;
            }

            .box p {
                font-size: 11px;
                line-height: 1.5;
            }
        }
    </style>
</head>
<body>
    <section class="about-hero">
        <h1>About Us</h1>
        <p>Learn more about who we are and what we do</p>
    </section>

    <section class="about-section">
        <div class="about-text">
            <h2>Who We Are</h2>
            <p>
                We are LaptopZone, a team of tech enthusiasts dedicated to helping people understand and choose the right laptops. Our focus is on providing clear, reliable, and easy-to-understand information for students, professionals, and everyday users.
            </p>

            <p>
                This website is created as a learning and practice project using
                HTML, CSS, and Laravel. We believe in clean design, simple structure,
                and effective functionality.
            </p>
        </div>

        <div class="about-boxes">
            <div class="box">
                <h3>Our Mission</h3>
                <p>
                    Our mission is to simplify laptop buying. With so many models, specifications, and price ranges available, choosing the right laptop can be confusing. We aim to break down complex technical details into simple, useful insights.
                </p>
            </div>

            <div class="box">
                <h3>Our Vision</h3>
                <p>
                    We believe technology should be accessible to everyone. Our goal is to become a trusted platform where users can confidently explore, compare, and choose       laptops that fit their needs and budget.
                </p>
            </div>

            <div class="box">
                <h3>Our Values</h3>
                <p>
                    At LaptopZone, we value honesty, clarity, and user-friendly content. We focus on providing accurate and easy-to-understand laptop information so everyone can make confident choices.
                </p>
            </div>
        </div>
    </section>

</body>
</html>
@include('layout.footer')