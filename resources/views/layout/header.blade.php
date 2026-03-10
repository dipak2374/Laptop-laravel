@include('layout.css')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>DealBuddy</title>
</head>
<body>
    <header class="main-header">
        <div class="header-top">
            <div class="container">
                <div class="logo">
                    <img src="{{ asset('logos/logo.png') }}" alt="DealBuddy">
                </div>

                <!-- Location -->
                <!-- <div class="location">
                    <span class="icon"><img src="{{ asset('storage/logos/locat.png') }}" alt=""></span>
                    <select>
                        <option>NZ wide</option>
                        <option>Cambridge</option>
                        <option>Hamilton</option>
                        <option>Rotorus</option>
                    </select>
                </div> -->

                <div class="search-container">
                    <input type="text" placeholder="Find your perfect deal" name="search">
                    <i class="fa fa-search search-icon"></i>
                </div>

                <div class="kia">
                    <h3>Kia Ora, Aotearoa!</h3>
                </div>
            </div>
        </div>

        <div class="header-bottom">
            <div class="nav-container">
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <nav class="nav-menu" id="navMenu">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('shope') }}">Shope</a>
                    <a href="{{ route('cart') }}">Cart</a>
                    <a href="{{ route('wishlist') }}">Wishlist</a>
                    <a href="{{ route('order') }}">Order</a>
                    <a href="{{ route('contect') }}">Contact</a>
                    <a href="{{ route('about') }}">About</a>

                    @guest
                    <div class="dropdown">
                        <a class="dropdown-toggle">Login <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('register') }}">Register</a></li>
                            <li><a href="{{ route('login') }}">Login</a></li>
                        </ul>
                    </div>
                    @endguest

                    <!-- @auth
                    <div class="dropdown">
                        <a class="dropdown-toggle">{{ auth()->user()->name }} <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('profile') }}">My Profile</a></li>
                            <li><a href="{{ route('editprofile') }}">Edit Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" style="background:none;border:none;cursor:pointer;color:inherit;font-size:inherit;">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endauth -->
                    <div class="profile">
                        <a href="{{ route('porfile') }}" class="talk-btn"><i class="fas fa-user"></i> Profile</a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
    
    <script>
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const navMenu = document.getElementById('navMenu');
        
        mobileMenuToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
        
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
            });
        });

        const dropdowns = navMenu.querySelectorAll('.dropdown');
        dropdowns.forEach(dropdown => {
            const toggle = dropdown.querySelector('.dropdown-toggle');
            toggle.addEventListener('click', (e) => {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                }
            });
        });
    </script>
    </header>
</body>
</html>