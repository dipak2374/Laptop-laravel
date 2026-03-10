@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <title>Document</title>
    <style>     
        :root{
            --green-primary: #12c766;
            --primary-text: #0ea85a;
            --card-bg: #f3fdfa;
            --card-shadow: rgba(0,0,0,0.1);
            --icon-bg: #12c766;
            --icon-text: #ffffff;
            --info-text: #666666;
            --text-black: #000000;
            --highlight-text: #12c766;
            --table-border: #eeeeee;
            --table-header-bg: #12c766;
            --border-light: #ddd;
            --bg-white: #ffffff;
            --bg-light: #f9f9f9;
            --bg-hover: #f3fdfa;
            --bg-pagination: #f3f3f3;
            --table-row-hover-bg: #f3fdfa;
        }
        
        .admin-header{
            color: var(--primary-text);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 10px 30px var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--icon-bg);
            color: var(--icon-text);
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
            color: var(--info-text);
            margin: 0;
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            color: var(--highlight-text);
        }

        .order-reports{
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .chart-container {
            width:100%;
            max-width:600px;
            margin:0 auto 24px auto;
        }

        .order-status-distribution {
            flex:1;
            min-width:260px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--table-border);
            text-align: left;
        }

        table th {
            background: var(--table-header-bg);
            color: var(--text-white);
            font-weight: 600;
        }
        
        table tr:hover {
            background: var(--table-row-hover-bg);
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
            background: var(--green-primary);
            color: var(--text-white);
            /* border-color: #000; */
        }

        .pagination .page-item.disabled .page-link {
            background: var(--bg-pagination);
            color: var(--text-light);
            cursor: not-allowed;
            pointer-events: none;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Dashboard</h3>
        </div>
        <div class="content">
            @php
                // Compute order status counts for chart and progress
                $completedCount = $orders->where('status', 'completed')->count();
                $cancelledCount = $orders->where('status', 'cancelled')->count();
                $pendingCount = $orders->where('status', 'pending')->count();
                $otherCount = $orders->whereNotIn('status', ['completed','cancelled','pending'])->count();
                $totalOrdersCount = isset($totalOrders) ? $totalOrders : $orders->count();
                // Progress percent = completed orders / total
                $progressPercent = $totalOrdersCount ? (int) round(($completedCount / $totalOrdersCount) * 100) : 0;
                $progressDegrees = $progressPercent * 3.6; // percent -> degrees for conic-gradient
            @endphp
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalUsers }}</h4>
                        <p>Total Users</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-box"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalProducts }}</h4>
                        <p>Products</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalOrders }}</h4>
                        <p>Orders</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                    <div class="stat-info">
                        <h4>₹{{ $orders->sum('total_amount') }}</h4>
                        <p>Revenue</p>
                    </div>
                </div>
            </div>
            <div class="card">
                <h3>Recent Order</h3>
                <div class="order-reports">
                    <div class="order-charts">
                        @php    
                            use Illuminate\Support\Carbon;
                            $months = collect();
                            $orderCounts = collect();
                            $now = Carbon::now();
                            for ($i = 11; $i >= 0; $i--) {
                                $month = $now->copy()->subMonths($i)->format('M Y');
                                $months->push($month);
                                $orderCounts->push($orders->whereBetween('created_at', [
                                    $now->copy()->subMonths($i)->startOfMonth(),
                                    $now->copy()->subMonths($i)->endOfMonth()
                                ])->count());
                            }
                        @endphp
                        <div class="chart-container">
                            <canvas id="ordersHistoryChart" width="600" height="260"></canvas>
                        </div>
                    </div>
                    <div class="report-section">
                        <div style="font-size:16px;font-weight:600;margin-bottom:10px;color:#0ea85a;">
                            Total Orders: {{ $totalOrders }}
                        </div>
                        <div style="display:flex;gap:20px;align-items:flex-start;margin-bottom:18px;flex-wrap:wrap;">
                            <div style="width:320px;">
                                <canvas id="ordersChart" width="320" height="240"></canvas>
                            </div>
                            <div class="order-status-distribution">
                                <p style="margin:0 0 6px 0;color:var(--info-text);">Order status distribution</p>
                                <ul style="list-style:none;padding:0;margin:0;line-height:1.8;font-size:14px;color:var(--text-black);">
                                    <li><strong style="color:#f59e0b;">Pending:</strong> {{ $pendingCount }}</li>
                                    <li><strong style="color:var(--highlight-text);">Completed:</strong> {{ $completedCount }}</li>
                                    <li><strong style="color:#ef4444;">Cancelled:</strong> {{ $cancelledCount }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders->sortByDesc('created_at')->take(null) as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->order_id }}</td>
                                <td>{{ $order->user ? $order->user->name : 'Unknown' }}</td>
                                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>{{ ucfirst($order->status) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 20px;">No orders found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<script>
    (function(){
        // Doughnut chart for order status
        const completed = {{ $completedCount ?? 0 }};
        const pending = {{ $pendingCount ?? 0 }};
        const cancelled = {{ $cancelledCount ?? 0 }};
        const ctx = document.getElementById('ordersChart');
        if (ctx) {
            new Chart(ctx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [pending, completed, cancelled],
                        backgroundColor: ['#f59e0b', '#12c766','#ef4444'],
                        hoverOffset: 6,
                    }]
                },
                options: {
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    maintainAspectRatio: false,
                }
            });
        }

        // Line chart for order history
        const months = @json($months);
        const orderCounts = @json($orderCounts);
        const ctx2 = document.getElementById('ordersHistoryChart');
        if (ctx2) {
            new Chart(ctx2.getContext('2d'), {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Orders per Month',
                        data: orderCounts,
                        borderColor: '#0ea85a',
                        backgroundColor: 'rgba(18,199,102,0.12)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointBackgroundColor: '#12c766',
                        pointBorderColor: '#fff',
                    }]
                },
                options: {
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision:0 } }
                    },
                    maintainAspectRatio: false,
                }
            });
        }
    })();
</script>