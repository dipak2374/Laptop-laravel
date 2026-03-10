@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #12c766;
            --primary-hover: #fff400;
            --secondary: #0ea85a;
            --bg-hero: #c7c7c7;
            --bg-page: #ffffff;
            --bg-form: #ffffff;
            --bg-footer: #f9f9f9;
            --text-dark: #333333;
            --text-muted: #666666;
            --text-light: #777777;
            --text-white: #ffffff;
            --border-light: #dddddd;
            --border-soft: #e5e5e5;
            --shadow-form: 0 12px 30px rgba(0,0,0,0.08);
        }

        .contact-hero {
            background: var(--bg-hero);
            color: var(--text-white);
            text-align: center;
            padding: 80px 20px;
        }

        .contact-hero h1 {
            font-size: 40px;
            margin: 0;
            font-weight: 700;
        }

        .contact-hero p {
            margin-top: 10px;
            font-size: 16px;
            font-weight: 400;
        }

        .contact-section {
            max-width: 1100px;
            margin: 70px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .contact-info h2 {
            font-size: 28px;
            color: var(--text-dark);
            margin-bottom: 15px;
        }

        .contact-info p {
            margin: 15px 0 25px;
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 14px;
        }

        .info-box {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            color: var(--text-dark);
            font-size: 14px;
        }

        .info-box i {
            font-size: 18px;
            color: var(--primary);
            margin-right: 12px;
            min-width: 20px;
        }

        .contact-form {
            display: flex;
            align-items: stretch;
        }

        .contact-form form {
            background: var(--bg-form);
            padding: 30px;
            border-radius: 20px;
            box-shadow: var(--shadow-form);
            width: 100%;
        }

        .contact-form input,
        .contact-form textarea {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border-radius: 10px;
            border: 1px solid var(--border-light);
            outline: none;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: 0.3s;
        }

        .contact-form input:focus,
        .contact-form textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 6px rgba(18, 199, 34, 0.25);
        }

        .contact-form textarea {
            resize: vertical;
            min-height: 120px;
        }

        .contact-form button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: var(--primary);
            color: var(--text-white);
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            font-weight: 600;
        }

        .contact-form button:hover {
            background: var(--primary-hover);
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(18, 199, 102, 0.2);
        }

        .success-alert {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .success-alert i {
            color: #28a745;
            font-size: 16px;
        }

        .error-message {
            display: block;
            color: #721c24;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .footer {
            background: var(--bg-footer);
            padding: 18px;
            /* text-align: center; */
            border-top: 1px solid var(--border-soft);
        }

        .footer p {
            font-size: 13px;
            color: var(--text-light);
        }

        /* Error message styling */
        span[style*="font-size: 12px"] {
            display: block;
            color: #721c24;
            font-size: 12px !important;
            margin-top: -10px;
            margin-bottom: 10px;
        }

        /* TABLET - 768px and below */
        @media (max-width: 768px) {
            .contact-hero {
                padding: 60px 20px;
            }

            .contact-hero h1 {
                font-size: 30px;
            }

            .contact-hero p {
                font-size: 15px;
            }

            .contact-section {
                margin: 50px auto;
                gap: 35px;
                padding: 0 15px;
            }

            .contact-info h2 {
                font-size: 24px;
            }

            .contact-info p {
                font-size: 13px;
                margin-bottom: 20px;
            }

            .info-box {
                font-size: 13px;
                margin-bottom: 12px;
            }

            .contact-form form {
                padding: 25px;
                border-radius: 16px;
            }

            .contact-form input,
            .contact-form textarea {
                padding: 11px 13px;
                margin-bottom: 12px;
                font-size: 13px;
            }

            .contact-form textarea {
                min-height: 100px;
            }

            .contact-form button {
                padding: 11px;
                font-size: 14px;
            }

            .success-alert {
                padding: 12px;
                margin-bottom: 12px;
                font-size: 13px;
            }

            .error-message {
                padding: 8px 10px;
                font-size: 11px;
                margin-bottom: 10px;
            }
        }

        /* MOBILE - 480px and below */
        @media (max-width: 480px) {
            .contact-hero {
                padding: 50px 20px;
            }

            .contact-hero h1 {
                font-size: 26px;
            }

            .contact-hero p {
                font-size: 14px;
            }

            .contact-section {
                grid-template-columns: 1fr;
                margin: 40px auto;
                gap: 30px;
                padding: 0 12px;
            }

            .contact-info {
                order: 2;
            }

            .contact-form {
                order: 1;
            }

            .contact-info h2 {
                font-size: 21px;
                margin-bottom: 12px;
            }

            .contact-info p {
                font-size: 12px;
                line-height: 1.5;
                margin-bottom: 18px;
            }

            .info-box {
                font-size: 12px;
                margin-bottom: 10px;
            }

            .contact-form form {
                padding: 20px;
                border-radius: 14px;
            }

            .contact-form input,
            .contact-form textarea {
                padding: 10px 12px;
                margin-bottom: 12px;
                font-size: 12px;
            }

            .contact-form textarea {
                min-height: 100px;
            }

            .contact-form button {
                padding: 10px;
                font-size: 13px;
                border-radius: 25px;
            }

            .success-alert {
                padding: 12px;
                margin-bottom: 12px;
                font-size: 12px;
                gap: 6px;
            }

            .success-alert i {
                font-size: 14px;
            }

            .error-message {
                padding: 7px 10px;
                font-size: 11px;
                margin-bottom: 10px;
            }

            .footer {
                padding: 15px;
            }

            .footer p {
                font-size: 12px;
            }
        }

        /* EXTRA SMALL - 360px and below */
        @media (max-width: 360px) {
            .contact-hero {
                padding: 40px 15px;
            }

            .contact-hero h1 {
                font-size: 24px;
            }

            .contact-hero p {
                font-size: 13px;
            }

            .contact-section {
                margin: 30px auto;
                gap: 25px;
                padding: 0 10px;
            }

            .contact-info h2 {
                font-size: 19px;
                margin-bottom: 10px;
            }

            .contact-info p {
                font-size: 11px;
                margin-bottom: 15px;
            }

            .info-box {
                font-size: 11px;
                margin-bottom: 8px;
            }

            .info-box i {
                font-size: 16px;
                margin-right: 10px;
            }

            .contact-form form {
                padding: 16px;
                border-radius: 12px;
            }

            .contact-form input,
            .contact-form textarea {
                padding: 9px 11px;
                margin-bottom: 10px;
                font-size: 11px;
            }

            .contact-form textarea {
                min-height: 90px;
            }

            .contact-form button {
                padding: 9px;
                font-size: 12px;
            }

            .success-alert {
                padding: 10px;
                margin-bottom: 10px;
                font-size: 11px;
                gap: 5px;
            }

            .success-alert i {
                font-size: 13px;
            }

            .error-message {
                padding: 6px 9px;
                font-size: 10px;
                margin-bottom: 8px;
            }

            .footer {
                padding: 12px;
            }

            .footer p {
                font-size: 11px;
            }
        }
    </style>
</head>
<body>
    <section class="contact-hero">
        <h1>Contact Us</h1>
        <p>We’d love to hear from you</p>
    </section>

    <section class="contact-section">
        <div class="contact-info">
            <h2>Get in Touch</h2>
            <p>This website has been developed as a college project to provide information about laptops and related technology. If you have any questions, suggestions, or feedback regarding this project, please feel free to contact us.</p>

            <div class="info-box">
                <i class="fas fa-map-marker-alt"></i>
                <span>Rajkot, India</span>
            </div>

            <div class="info-box">
                <i class="fas fa-envelope"></i>
                <span>Dipak@example.com</span>
            </div>

            <div class="info-box">
                <i class="fas fa-phone"></i>
                <span>+91 98248 11401</span>
            </div>
        </div>

        <div class="contact-form">

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf

                @if (session('success'))
                    <div class="success-alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <input 
                    type="text" 
                    name="name" 
                    placeholder="Your Name" 
                    value="{{ old('name') }}"
                    required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <input 
                    type="email" 
                    name="email" 
                    placeholder="Your Email" 
                    value="{{ old('email') }}"
                    required>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <textarea 
                    name="message" 
                    rows="5" 
                    placeholder="Your Message" 
                    required>{{ old('message') }}</textarea>
                @error('message')
                    <span class="error-message">{{ $message }}</span>
                @enderror

                <button type="submit">Send Message</button>
            </form>
        </div>
    </section>
</body>
</html>
@include('layout.footer')