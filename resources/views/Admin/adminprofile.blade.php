@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root{
            --primary-color: #12c766;
            --secondary-color: #f3fdfa;
            --text-white: #fff;
            --text-black: #000;
            --text-dark: #ccc;
            --text-color: #333;
            --text-light: #666;
            --border-color: #eee;
            --btn-hover: #fff400;
            --page-bg: #f2f2f2;
            --bg-white: #ffffff;
            --footer-color: #555;
            --box-shadow: rgba(0,0,0,0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--page-bg);
        }

        main {
            flex: 1;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .profile-wrapper {
            width: 900px;
            background: var(--secondary-color);
            border-radius: 18px;
            box-shadow: 0 20px 50px var(--box-shadow);
            overflow: hidden;
            height: fit-content;
        }

        .profile-top {
            background: var(--primary-color);
            padding: 30px;
            color: var(--text-white);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .avatar {
            width: 90px;
            height: 90px;
            background: var(--bg-white);
            color: var(--text-black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
        }

        .profile-top h3 {
            font-size: 22px;
        }

        .profile-top p {
            font-size: 13px;
            color: var(--text-dark);
        }

        .profile-content {
            padding: 30px;
            background: var(--secondary-color);
        }

        .section-title {
            font-size: 18px;
            margin-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 6px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: var(--bg-white);
            padding: 18px;
            border-radius: 14px;
            text-align: center;
        }

        .stat-box h4 {
            font-size: 22px;
            color: var(--text-black);
        }

        .stat-box p {
            font-size: 13px;
            color: var(--text-light);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-box {
            background: var(--bg-white);
            padding: 14px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--text-color);
        }

        .info-box i {
            color: var(--primary-color);
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 30px;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }

        .btn-edit {
            background: var(--primary-color);
            color: var(--text-white);
        }

        .btn-edit:hover {
            color: var(--text-black);
            background: var(--btn-hover);
        }

        .btn-logout {
            background: var(--bg-white);
            color: var(--text-black);
            border: 1px solid var(--border-color);
        }

        .btn-logout:hover {
            background: var(--text-black);
            color: var(--text-white);
        }

        footer {
            background: var(--bg-white);
            text-align: center;
            padding: 12px;
            font-size: 13px;
            color: var(--text-light);
            border-top: 1px solid var(--border-color);
        }

        @media (max-width: 768px) {
            .profile-wrapper {
                width: 100%;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main>
        <div class="profile-wrapper">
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
                    <h3>{{ auth()->user()->name ?? 'Admin' }}</h3>
                    <p>{{ auth()->user()->email ?? '' }}</p>
                </div>
            </div>

            <div class="profile-content">
                <div class="section-title">Account Statistics</div>
                <div class="stats">
                    <div class="stat-box">
                        <h4>{{ \App\Models\Order::count() }}</h4>
                        <p>Total Orders</p>
                    </div>
                    <div class="stat-box">
                        <h4>{{ \App\Models\User::count() }}</h4>
                        <p>Total Users</p>
                    </div>
                </div>

                <div class="section-title">Personal Information</div>
                    <div class="info-grid">
                        <div class="info-box">
                        <i class="fas fa-phone"></i>
                        <span>{{ auth()->user()->phone ?? '—' }}</span>
                    </div>
                    <div class="info-box">
                        <i class="fas fa-envelope"></i>
                        <span>{{ auth()->user()->email ?? '—' }}</span>
                    </div>
                </div>

                <div class="actions">
                    <a href="{{ route('admin.edit.profile') }}"><button class="btn btn-edit"><i class='fas fa-user-edit'></i> Edit Profile</button></a>
                    <a href="{{ route('forgot.password', ['email' => auth()->user()->email]) }}"><button class="btn btn-edit"><i class='fas fa-key'></i> Change Password</button></a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-logout"><i class="fa fa-sign-out"></i> Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>