@include('Admin.AdminLayout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .content{
            padding: 40px;
        }

        .user-details-card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            max-width: 600px;
        }

        .back-link{
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="content">
            <h2>User Details</h2>
            <div class="user-details-card">
                <p><strong>ID:</strong> {{ $user->id }}</p>
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Phone:</strong> {{ $user->phone ?? '—' }}</p>
                <p><strong>Role:</strong> {{ $user->role }}</p>
                <p><strong>Status:</strong> {{ $user->status ?? '—' }}</p>
                <p><strong>Created At:</strong> {{ $user->created_at }}</p>
            </div>
            <p class="back-link"><a href="{{ route('Admin.user') }}">Back to list</a></p>
        </div>
    </div>    
</body>
</html>

@include('Admin.AdminLayout.footer')