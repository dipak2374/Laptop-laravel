@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
            --primary-dark: #0ea85a;
            --primary-hover: #fff400;

            --bg-page: #f2f2f2;
            --bg-card: #ffffff;
            --bg-soft: #f3fdfa;
            --bg-footer: #ffffff;
            --bg-dark: #000000;

            --text-dark: #000000;
            --text-muted: #666666;
            --text-white-dark: #555555;
            --text-light: #cccccc;
            --text-white: #ffffff;

            --border-light: #eeeeee;
            --border-default: #dddddd;

            --shadow-strong: 0 20px 50px rgba(0,0,0,0.15);
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--bg-page);
        }

        main {
            flex: 1;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .profile-wrapper {
            max-width: 900px;
            width: 100%;
            margin: 0 12px;
            background: var(--bg-card);
            border-radius: 18px;
            box-shadow: var(--shadow-strong);
            overflow: hidden;
        }

        .profile-top {
            background: var(--primary);
            padding: 30px;
            color: var(--text-white);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: var(--bg-footer);
            color: var(--text-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .profile-top h3 {
            font-size: 22px;
        }

        .profile-top p {
            font-size: 13px;
        }
        
        .profile-content {
            padding: 28px;
            background: var(--bg-soft);
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 15px;
            border-bottom: 2px solid var(--border-light);
            padding-bottom: 6px;
            color: var(--text-dark);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .stat-box {
            background: var(--bg-card);
            padding: 14px;
            border-radius: 12px;
            text-align: center;
        }

        .stat-box h4 {
            font-size: 20px;
            color: var(--text-dark);
        }

        .stat-box p {
            font-size: 13px;
            color: var(--text-muted);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 18px;
        }

        .inf-box {
            background: var(--bg-card);
            padding: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--text-dark);
        }

        .inf-box i {
            color: var(--primary);
            font-size: 20px;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 6px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-edit {
            background: var(--primary);
            color: var(--text-white);
        }

        .btn-edit:hover {
            background: var(--primary-dark);
            color: var(--text-white);
        }

        .btn-logout {
            background: var(--bg-footer);
            color: var(--text-dark);
            border: 1px solid var(--text-dark);
        }

        .btn-logout:hover {
            background: var(--bg-dark);
            color: var(--text-white);
        }

        footer {
            /* background: var(--bg-footer); */
            /* text-align: center; */
            padding: 12px;
            font-size: 13px;
            color: var(--text-white-dark);
            /* border-top: 1px solid var(--border-default); */
        }

        /* Responsive adjustments */
        @media (max-width: 900px) {
            .profile-top {
                padding: 22px;
                gap: 14px;
            }

            .profile-content {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .profile-top {
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 12px;
            }

            .profile-top h3 { font-size: 20px; }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }
        }

        @media (max-width: 480px) {
            .avatar { width: 72px; height: 72px; font-size: 28px; }
            .profile-content { padding: 16px; }
            .section-title { font-size: 16px; }
            .stat-box h4 { font-size: 18px; }

            .actions { flex-direction: column; }
            .actions .btn { width: 100%; justify-content: center; padding: 12px; }
        }

        @media (max-width: 360px) {
            .avatar { width: 64px; height: 64px; font-size: 24px; }
            .profile-top { padding: 16px; }
            main { padding: 20px 12px; }
        }
    </style>
</head>
<body>
    @auth
    <main>
        <div class="profile-wrapper">

            <!-- TOP -->
            <div class="profile-top">
                @if(optional(auth()->user())->avatar)
                    <div class="avatar">
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" style="width:90px;height:90px;border-radius:50%;object-fit:cover;">
                    </div>
                @else
                    <div class="avatar">
                        <i class="fas fa-user"></i>
                    </div>
                @endif
                <div>
                    <h3>{{ auth()->user()->name ?? 'User' }}</h3>
                    <p>{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>

            <!-- CONTENT -->
            <div class="profile-content">

                <div class="section-title">Account Statistics</div>
                <div class="stats">
                    <div class="stat-box">
                        <h4>{{ \App\Models\Order::where('user_id', auth()->user()->id)->count() }}</h4>
                        <p>My Orders</p>
                    </div>
                    <div class="stat-box">
                        <h4>{{ \App\Models\CartItem::where('user_id', auth()->user()->id)->count() }}</h4>
                        <p>My Cart</p>
                    </div>
                    <div class="stat-box">
                        <h4>{{ \App\Models\Wishlist::where('user_id', auth()->user()->id)->count() }}</h4>
                        <p>My Wishlist</p>
                    </div>

                </div>

                <div class="section-title">Personal Information</div>
                <div class="info-grid">
                    <div class="inf-box">
                        <i class="fas fa-phone"></i>
                        <span>{{ auth()->user()->phone ?? '—' }}</span>
                    </div>
                    <div class="inf-box">
                        <i class="fas fa-envelope"></i>
                        <span>{{ auth()->user()->email ?? '—' }}</span>
                    </div>

                </div>

                <div class="actions">
                    <a href="{{ route('editprofile') }}"><button class="btn btn-edit"><i class='fas fa-user-edit'></i> Edit Profile</button></a>
                    <a href="{{ route('forgot.password', ['email' => auth()->user()->email]) }}"><button class="btn btn-edit"><i class='fas fa-key'></i> Change Password</button></a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-logout"><i class="fa fa-sign-out"></i> Logout</button>
                    </form>
                </div>

            </div>
        </div>
    </main>
    @endauth

    @guest
    <main style="display:flex;justify-content:center;align-items:center;min-height:60vh;">
        <div style="max-width:800px;background:#fff;padding:30px;border-radius:12px;text-align:center;">
            <h2>Please login to view your profile</h2>
            <p style="margin-top:12px;"><a href="{{ route('login') }}" class="btn btn-edit" style="text-decoration:none;display:inline-block;">Login</a></p>
        </div>
    </main>
    @endguest

</body>
</html>

@include('layout.footer')