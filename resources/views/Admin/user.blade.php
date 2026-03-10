@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    :root {
        --green-primary: #12c766;
        --green-dark: #0ea85a;
        --green-light: #f3fdfa;
        --yellow-accent: #fff400;

        --text-black: #000;
        --text-dark: #333;
        --text-gray: #666;
        --text-white: #fff;

        --bg-white: #ffffff;
        --bg-light: #12c766;

        --border-light: #eee;
        --border-gray: #d1d5db;

        --success: green;
        --danger: red;

        --pagination-bg: #000;
        --pagination-hover: #333;
        --pagination-disabled: #666;

        --shadow-card: 0 10px 30px rgba(0,0,0,0.1);
    }

        .admin-header{
            color: var(--green-dark);
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
    
        .stat-card {
            background: var(--green-light);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            display: flex;
            align-items: center;
            gap: 15px;
        }
    
        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--green-primary);
            color: var(--text-white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    
        .stat-info h4 {
            font-size: 20px;
            margin: 0;
        }
    
        .stat-info p {
            font-size: 13px;
            color: var(--text-gray);
            margin: 0;
        }
    
        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
        }
    
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    
        .table-header {
            color: var(--green-dark);
        }
    
        .add-btn {
            background: var(--green-primary);
            color: var(--text-white);
            padding: 10px 22px;
            border-radius: 25px;
            text-decoration: none;
            font-size: 14px;
        }
    
        .add-btn:hover {
            color: var(--text-black);
            background: var(--yellow-accent);
        }
    
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
    
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            font-size: 14px;
        }
    
        table th {
            background: var(--bg-light);
            font-weight: 600;
            color: var(--text-white);
        }
    
        table tr:hover {
            background: var(--green-light);
        }
    
        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 12px;
            color: var(--text-white);
        }
    
        .badge-active { background: var(--success); }
        .badge-inactive { background: var(--danger); }
    
        .action-btn a {
            margin-right: 8px;
            color: var(--text-black);
            text-decoration: none;
            font-size: 14px;
        }
    
        .user-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    
        .pagination-wrapper {
            margin-top: 25px;
            display: flex;
            justify-content: flex-end;
        }
    
        .pagination {
            display: flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
            flex-wrap: wrap;
        }
    
        .pagination li {
            display: inline-flex;
        }
    
        .pagination li a,
        .pagination li span {
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: 8px;
            border: 1px solid var(--border-gray);
            background: var(--bg-white);
            color: var(--text-primary);
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;    
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
        }
    
        .pagination li a:hover {
            background: linear-gradient(135deg, var(--primary-gradient-start), var(--primary-gradient-end));
            color: var(--text-white);
            border-color: transparent;
            transform: translateY(-1px);
        }
    
        .pagination li.active span {
            background: linear-gradient(135deg, var(--primary-gradient-start), var(--primary-gradient-end));
            color: var(--text-white);
            border-color: transparent;
            cursor: default;
        }
    
        .pagination li.disabled span {
            background: var(--bg-light);
            color: var(--text-gray);
            border-color: var(--border-gray);
            cursor: not-allowed;
        }
    
        .pagination svg {
            width: 16px;
            height: 16px;
        }
    
        .pagination li a,
        .pagination li span {
            background: var(--text-black);
            color: var(--text-white);
            border-color: var(--text-black);
        }
    
        .pagination li a:hover {
            background: var(--text-dark-gray);
            color: var(--text-white);
            border-color: var(--text-dark-gray);
        }
    
        .pagination li.active span {
            background: var(--text-black);
            color: var(--text-white);
            border-color: var(--text-black);
        }
    
        .pagination li.disabled span {
            background: var(--bg-dark-gray);
            color: var(--text-gray);
            border-color: var(--border-gray);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Users Management</h3>
        </div>
    
        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalUsers ?? $users->count() }}</h4>
                        <p>Total Users</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
                    <div class="stat-info">
                        <h4>{{ $adminsCount ?? $users->where('role', 'admin')->count() }}</h4>
                        <p>Admins</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user"></i></div>
                    <div class="stat-info">
                        <h4>{{ $normalCount ?? $users->where('role', 'user')->count() }}</h4>
                        <p>Normal Users</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-check"></i></div>
                    <div class="stat-info">
                        <h4>{{ $activeCount ?? $users->where('status', 'active')->count() }}</h4>
                        <p>Active Users</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-user-minus"></i></div>
                    <div class="stat-info">
                        <h4>{{ $activeCount ?? $users->where('status', 'inactive')->count() }}</h4>
                        <p>Inactive Users</p>
                    </div>
                </div>
            </div>
    
            <div class="card">
                <div class="table-header">
                    <h3>Users List</h3>
                    <a href="{{ route('Admin.user.create') }}" class="add-btn">+ Add User</a>
                </div>
    
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Password</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                            <td>
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" class="user-img">
                                @else
                                    <img src="https://placehold.co/40x40/cccccc/666666?text=U" class="user-img">
                                @endif
                            </td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->email }}</td>
                            <td>********</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                @if($user->status === 'active')
                                    <span class="badge badge-active">Active</span>
                                @else
                                    <span class="badge badge-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $user->created_at->format('Y-m-d h:i A') }}</td>
                            <td class="action-btn">
                                <a href="{{ route('Admin.user.edit', $user) }}" title="Edit"><i class="fas fa-edit" style="color: blue;"></i></a>
                                <form action="{{ route('Admin.user.destroy', $user) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border:none;background:transparent;color:#000;cursor:pointer"><i class="fas fa-trash delete" style="color: red;"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
    
                <div class="pagination-wrapper">
                    {{ $users->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')