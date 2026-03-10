@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
            --primary-soft: #f3fdfa;
            --pending-bg: #fff3cd;
            --pending-text: #856404;
            --processing-bg: #d1ecf1;
            --processing-text: #0c5460;
            --completed-bg: #d4edda;
            --completed-text: #155724;
            --cancelled-bg: #f8d7da;
            --cancelled-text: #721c24;
            --delivered-bg: #d7daf8;
            --delivered-text: #1d4ed8;
            --bg-card: #ffffff;
            --bg-table-head: #f9f9f9;
            --bg-hover: #f3fdfa;
            --text-dark: #333333;
            --text-muted: #666666;
            --text-light: #777777;
            --border-light: #eeeeee;
            --shadow-soft: 0 10px 30px rgba(0,0,0,0.1);
        }

        .container-main {
            max-width: 1300px;
            margin: 0 auto;
            padding: 20px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--primary-dark);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--primary-soft);
            padding: 20px;
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-info h4 {
            font-size: 20px;
            margin: 0;
            font-weight: 600;
            color: var(--text-dark);
        }

        .stat-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .card {
            background: var(--bg-card);
            padding: 20px;
            border-radius: 12px;
            box-shadow: var(--shadow-soft);
            margin-bottom: 30px;
        }

        .card h3 {
            margin-bottom: 15px;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th,
        table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            font-size: 14px;
        }

        table th {
            background: var(--bg-table-head);
            font-weight: 600;
            color: var(--text-dark);
        }

        table tr:hover {
            background: var(--bg-hover);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: var(--pending-bg);
            color: var(--pending-text);
        }

        .status-processing {
            background: var(--processing-bg);
            color: var(--processing-text);
        }

        .status-completed {
            background: var(--completed-bg);
            color: var(--completed-text);
        }

        .status-cancelled {
            background: var(--cancelled-bg);
            color: var(--cancelled-text);
        }

        .status-delivered {
            background: var(--delivered-bg);
            color: var(--delivered-text);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-info {
            background: var(--processing-bg);
            color: var(--processing-text);
            border: 1px solid #bee5eb;
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            table th,
            table td {
                font-size: 13px;
            }
        }

        .btn-review {
            background: linear-gradient(135deg, #12c766 0%, #0ea85a 100%);
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 2px 8px rgba(18, 199, 102, 0.2);
        }

        .btn-review:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(18, 199, 102, 0.3);
            text-decoration: none;
            color: white;
        }

        .btn-disabled {
            background: #ccc;
            color: #666;
            cursor: not-allowed;
            box-shadow: none;
        }

        .btn-disabled:hover {
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body>   
    <div class="container-main">
        <h1 class="page-title">My Orders</h1>
    
        @if ($orders->count() > 0)
            <!-- STATS -->
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
                    <div class="stat-info">
                        <h4>{{ $orders->count() }}</h4>
                        <p>Total Orders</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $orders->where('status', 'completed')->count() }}</h4>
                        <p>Completed</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="stat-info">
                        <h4>{{ $orders->where('status', 'pending')->count() }}</h4>
                        <p>Pending</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $orders->where('status', 'cancelled')->count() }}</h4>
                        <p>cancelled</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-rupee-sign"></i></div>
                    <div class="stat-info">
                        <h4>₹{{ number_format($orders->sum('total_amount'), 0) }}</h4>
                        <p>Total Spent</p>
                    </div>
                </div>
            </div>
    
            <!-- ORDERS TABLE -->
            <div class="card">
                <h3>Order History</h3>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Date</th>
                                <th>Image</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td style="width:80px;">
                                        @php
                                            $img = $order->image ?? ($order->product ? $order->product->image : null);
                                        @endphp
                                        @if($img)
                                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $order->product->name ?? $order->product_name }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                                        @else
                                            <div style="width:64px;height:64px;background:#f0f0f0;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#999;">N/A</div>
                                        @endif
                                    </td>
    
                                    <td>
                                        @if ($order->product)
                                            {{ $order->product->name }}
                                        @else
                                            <em>Product not available</em>
                                        @endif
                                    </td>
                                    <td>{{ $order->quantity }}</td>
                                    <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                    <td>
                                        <span class="status-badge status-{{ strtolower($order->status) }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($order->status === 'completed' && $order->product)
                                            <a href="{{ route('rating.show', $order->product_id) }}" class="btn-review" title="Write a review for this product">
                                                <i class="fas fa-star"></i> Write Review
                                            </a>
                                        @elseif($order->status !== 'completed')
                                            <button class="btn-review btn-disabled" disabled title="Product not yet delivered">
                                                <i class="fas fa-hourglass-half"></i> Not Delivered
                                            </button>
                                        @else
                                            <span style="color: #999; font-size: 12px;">
                                                <i class="fas fa-exclamation-circle"></i> No Product
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info">
                <strong>No orders yet!</strong> Start shopping and place your first order.
                <a href="{{ route('shope') }}" style="color: #0c5460; text-decoration: underline; margin-left: 10px;">Continue Shopping →   </a>
            </div>
        @endif
    </div>
</body>
</html>

@include('layout.footer')