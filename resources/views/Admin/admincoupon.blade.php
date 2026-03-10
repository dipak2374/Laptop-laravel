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
            --green-soft: #f3fdfa;

            --yellow-accent: #fff400;

            --text-black: #000;
            --text-dark: #333;
            --text-gray: #666;
            --text-white: #fff;

            --bg-white: #ffffff;
            --bg-light: #12c766;
            --bg-hover: #f3fdfa;

            --border-light: #dddddd;
            --border-table: #eeeeee;

            --success-bg: #e6f7ea;
            --success-text: #1e7e34;

            --danger-bg: #fdecea;
            --danger-text: #b71c1c;

            --warning-bg: #fff3cd;
            --warning-text: #856404;

            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .admin-header{
            color: var(--green-dark);
        }

        .content {
            padding: 30px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--bg-hover);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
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
            font-size: 18px;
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

        .card {
            background: var(--bg-white);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .card-header h3 {
            margin: 0;
            font-size: 18px;
            color: var(--green-primary);
        }

        .add-btn {
            padding: 10px 22px;
            border-radius: 25px;
            background: var(--green-primary);
            color: var(--text-white);
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .add-btn:hover {
            color: var(--text-black);
            background: var(--yellow-accent);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-table);
            text-align: left;
            vertical-align: middle;
        }

        table th {
            background: var(--bg-light);
            color: var(--text-white);
            font-weight: 600;
        }

        table tr:hover {
            background: var(--bg-hover);
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .active {
            background: var(--success-bg);
            color: var(--success-text);
        }

        .inactive {
            background: var(--danger-bg);
            color: var(--danger-text);
        }

        .expired {
            background: var(--warning-bg);
            color: var(--warning-text);
        }

        .actions i {
            margin-right: 10px;
            cursor: pointer;
        }

        .delete {
            color: var(--danger-text);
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
        }

        .pagination .page-item {
            list-style: none;
        }

        .pagination .page-link {
            min-width: 32px;
            height: 32px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: var(--bg-white);
            color: var(--text-black);
            font-size: 13px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .pagination .page-link:hover {
            background: var(--bg-hover);
            border-color: var(--border-light);
            color: var(--text-black);
        }

        .pagination .page-item.active .page-link {
            background: var(--text-black);
            color: var(--text-white);
            border-color: var(--text-black);
        }

        .pagination .page-item.disabled .page-link {
            background: var(--bg-disabled);
            color: var(--text-disabled);
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Coupons Management</h3>
        </div>
    
        <div class="content">
    
            @if(session('success'))
                <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 12px; margin-bottom: 20px; color: #155724;">
                    {{ session('success') }}
                </div>
            @endif
    
            @if(session('error'))
                <div style="background: #f8d7da; border: 1px solid #f5c6cb; border-radius: 8px; padding: 12px; margin-bottom: 20px; color: #721c24;">
                    {{ session('error') }}
                </div>
            @endif
    
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalCoupons }}</h4>
                        <p>Total Coupons</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $activeCoupons }}</h4>
                        <p>Active Coupons</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $inactiveCoupons }}</h4>
                        <p>Inactive Coupons</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <h4>{{ $expiredCoupons }}</h4>
                        <p>Expired Coupons</p>
                    </div>
                </div>
            </div>
    
            <div class="card">
                <div class="card-header">
                    <h3>Coupon Management</h3>
                    <a href="{{ route('admin.coupons.create') }}" class="add-btn">
                        <i class="fas fa-plus"></i> Add Coupon
                    </a>
                </div>
    
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Usage Limit</th>
                            <th>Used</th>
                            <th>Expires At</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
    
                    <tbody>
                        @forelse($coupons as $coupon)
                        <tr>
                            <td>{{ $loop->iteration + ($coupons->currentPage() - 1) * $coupons->perPage() }}</td>
                            <td><strong>{{ $coupon->code }}</strong></td>
                            <td>
                                @if($coupon->type == 'percent')
                                    <span style="color: #007bff;">Percentage</span>
                                @else
                                    <span style="color: #28a745;">Fixed</span>
                                @endif
                            </td>
                            <td>
                                @if($coupon->type == 'percent')
                                    {{ number_format($coupon->value, 0) }}%
                                @else
                                    ₹{{ number_format($coupon->value, 2) }}
                                @endif
                            </td>
                            <td>
                                @if($coupon->usage_limit)
                                    {{ $coupon->usage_limit }}
                                @else
                                    <span style="color: #999;">Unlimited</span>
                                @endif
                            </td>
                            <td>{{ $coupon->used}}</td>
                            <td>
                                @if($coupon->expires_at)
                                    {{ \Carbon\Carbon::parse($coupon->expires_at)->format('M d, Y') }}
                                    @if(\Carbon\Carbon::parse($coupon->expires_at)->isPast())
                                        <!-- <small style="color: #dc3545;">(Expired)</small> -->
                                    @endif
                                @else
                                    <span style="color: #999;">No expiry</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $isExpired = $coupon->expires_at && \Carbon\Carbon::parse($coupon->expires_at)->isPast();
                                @endphp
                                @if($isExpired)
                                    <span class="badge expired">Expired</span>
                                @elseif($coupon->active)
                                    <span class="badge active">Active</span>
                                @else
                                    <span class="badge inactive">Inactive</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.coupons.edit', $coupon->id) }}" style="color: #007bff; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this coupon?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">
                                        <i class="fas fa-trash delete"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
    
                        @empty
                        <tr>
                            <td colspan="9" style="text-align:center; padding: 30px;">No coupons found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
    
                <div class="pagination-wrapper">
                    {{ $coupons->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')