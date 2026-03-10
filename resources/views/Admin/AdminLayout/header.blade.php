<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root{
            --bg-page: #f4f4f4;
            --primary: #12c766;
            --text-white: #ffffff;
            --bg-white: #ffffff;
            --btn-hover: #fff400;
            --text-hover: #000000;
            --box-shadow: rgba(0,0,0,0.1);
            --text-gray: #666666;
            --border: #dddddd;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--bg-page);
        }

        /* LAYOUT */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: var(--primary);
            color: var(--text-white);
            padding: 20px;
        }

        .sidebar img {
            width: 200px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-white);
            text-decoration: none;
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--btn-hover);
            color: var(--text-hover);
        }

        /* MAIN */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* HEADER */
        .admin-header {
            height: 60px;
            background: var(--bg-white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 25px;
            box-shadow: 0 5px 15px var(--box-shadow);
        }

        .admin-header h3 {
            font-size: 18px;
        }

        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-header-right .icon {
            font-size: 18px;
            cursor: pointer;
            color: var(--text-gray);
        }

        .admin-header-right .profile {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .admin-header-right .profile img {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid var(--border);
        }

        /* CONTENT */
        .content {
            padding: 30px;
            flex: 1;
        }

        .card {
            background: var(--bg-white);
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px var(--box-shadow);
        }

        /* MOBILE */
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        <div class="sidebar">
            <img src="{{ asset('storage/logos/logo.png') }}" alt="Admin Logo">

            <a href="{{ route('Admin.dashboard') }}" class="{{ Route::is('Admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('Admin.user') }}" class="{{ Route::is('Admin.user') ? 'active' : '' }}"><i class="fas fa-users"></i> Users</a>
            <a href="{{ route('Admin.adminproduct') }}" class="{{ Route::is('Admin.adminproduct') ? 'active' : '' }}"><i class="fas fa-box"></i> Products</a>
            <a href="{{ route('Admin.adminorder') }}" class="{{ Route::is('Admin.adminorder') ? 'active' : '' }}"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="{{ route('admin.coupons') }}" class="{{ Route::is('admin.coupons') ? 'active' : '' }}"><i class="fas fa-tags"></i> Coupons</a>
            <a href="{{ route('Admin.admincontact') }}" class="{{ Route::is('Admin.admincontact') ? 'active' : '' }}"><i class="fas fa-envelope"></i> Contact</a>
            <a href="{{ route('admin.reviews') }}" class="{{ Route::is('admin.reviews') ? 'active' : '' }}"><i class="fas fa-star"></i> Reviews</a>
            <a href="{{ route('Admin.adminprofile') }}" class="{{ Route::is('Admin.adminprofile') ? 'active' : '' }}"><i class="fas fa-user"></i> Profile</a>
            {{-- <a href="#"><i class="fas fa-sign-out-alt"></i> Logout</a> --}}
        </div>

<!-- 
        <div class="admin-header">
            <h3>Dashboard</h3>
            <div class="admin-header-right">
                <div class="profile">
                    <img src="https://via.placeholder.com/100" alt="Admin">
                    <span>Admin</span>
                </div>
            </div>
        </div> -->

</body>
</html>