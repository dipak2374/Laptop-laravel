@include('layout.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <footer class="footer">
        <div class="footer-container">
            <div class="footer-box">
                <h3><img src="{{ asset('logos/dealbuddy.png') }}" alt="Dealbuddy Logo"></h3>
                <p>
                    Dealbuddy aims to help customers discover new experiences and products at the lowest possible prices – supporting local businesses to thrive.
                </p><br>
                <p>
                    Let's find your perfect deal !!
                </p>
                <div class="apps-url">
                    <div class="app">
                        <a href="https://apps.apple.com/nz/app/myDealBuddy/id1626704149" target="_blank" rel="noopener noreferrer"><img src="{{ asset('logos/app-store.png') }}" alt=""></a>
                    </div>
                    <div class="play">
                        <a href="https://play.google.com/store/apps/details?id=com.mydealbuddy" target="_blank" rel="noopener noreferrer"><img src="{{ asset('logos/google-play.png') }}" alt=""></a>
                    </div>
                </div>
            </div>
    
            <div class="footer-box">
                <h4>Quick Links</h4>
                <ul>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('home') }}"> Home</a></li>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('shope') }}"> Shope</a></li>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('cart') }}"> Cart</a></li>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('order') }}"> Order</a></li>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('contect') }}"> Contect</a></li>
                    <li><img src="{{ asset('logos/arrow.png') }}" alt=""><a href="{{ route('about') }}"> About</a></li>
                </ul>
            </div>
    
            <div class="footer-box">
                <h4>Contact Us</h4>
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
    
            <div class="footers-box">
                <h3><img src="{{ asset('logos/face.png') }}" alt=""></h3>
            </div>
        </div>
    
        <div class="footer-text">
            <div class="footer-mideal">
                <div class="text">
                    <p>Third-party trademarks are the property of their respective third-party owners. Presence of a third-party trademark does not mean that dealbuddy has any relationship with that third-party or that the third-party endorses dealbuddy or its services.</p>
                </div>
                <div class="footer-bottom">
                    <div class="deal">
                        <p>© 2026 Dealbuddy. All rights reserved.</p>
                    </div>
                    <div class="demo"></div>
                    <div class="terms">
                        <h4><a href="{{ route('terms') }}" style="margin-right: 10px;">Terms of use </a> | <a href="{{ route('private') }}" style="margin-left: 10px;"> Private Policy</a></p></h4>
                    </div>
                    <div class="social">
                        <a href="https://www.facebook.com/" target="_blank"><img src="{{ asset('logos/Facebook.png') }}" alt="Facebook"></a>
                        <a href="https://www.instagram.com/" target="_blank"><img src="{{ asset('logos/instagram.png') }}" alt="Instagram"></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>