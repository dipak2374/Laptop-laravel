@include('Admin.AdminLayout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            --green-primary: #12c766;
            --green-dark: #0ea85a;
            --green-soft: #f3fdfa;

            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #0d6efd;

            --text-dark: #333;
            --text-gray: #666;
            --text-white: #fff;
            --text-black: #000;
            --text-light: #999;

            --bg-white: #ffffff;
            --bg-light: #12c766;
            --bg-hover: #f3fdfa;
            --bg-pagination: #f3f3f3;

            --border-light: #ddd;
            --border-table: #eee;

            --shadow-card: 0 10px 30px rgba(0,0,0,0.1);
            --shadow-menu: 0 10px 25px rgba(0,0,0,0.15);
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
            background: var(--bg-hover);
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
            color: var(--green-dark);
        }
    
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
    
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-table);
            text-align: left;
            font-size: 14px;
        }
    
        table th {
            background: var(--bg-light);
            color: var(--text-white);
            font-weight: 600;
        }
    
        table tr:hover {
            background: var(--bg-hover);
        }
    
        .order-img {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            border: 1px solid var(--border-light);
            object-fit: cover;
        }
    
        .badge {
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            color: var(--text-white);
            font-weight: 600;
            cursor: pointer;
        }
    
        .badge-completed { background: var(--success); }
        .badge-pending { background: var(--warning); color:#000; }
        .badge-cancelled { background: var(--danger); }
    
        .status-wrapper {
            position: relative;
            display: inline-block;
        }
    
        .status-menu {
            position: absolute;
            top: 36px;
            left: 0;
            background: var(--bg-white);
            border-radius: 10px;
            box-shadow: var(--shadow-menu);
            width: 140px;
            display: none;
            z-index: 10;
            overflow: hidden;
        }
    
        .status-menu div {
            padding: 10px 12px;
            font-size: 13px;
            cursor: pointer;
        }
    
        .status-menu div:hover {
            background: var(--bg-hover);
        }

        .menu-pending {
            color: var(--warning-text);
        }

        .menu-cancelled {
            color: var(--danger-text); 
        }

        .menu-completed {
            color: var(--success-text);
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
            <h3>Orders Management</h3>
        </div>

        <div class="content">

            @if(session('success'))
                <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 12px; margin-bottom: 20px; color: #155724;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-shopping-cart"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalOrders }}</h4>
                        <p>Total Orders</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-info">
                        <h4>{{ $pendingOrders }}</h4>
                        <p>Pending</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $completedOrders }}</h4>
                        <p>Completed</p>
                    </div>
                </div>


                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $cancelledOrders }}</h4>
                        <p>Cancelled</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h3>Orders List</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Order ID</th>
                            <th>Image</th>
                            <th>Email</th>
                            <th>Product Name</th>
                            <th>Quantity</th>
                            <th>Address</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration + ($orders->currentPage() - 1) * $orders->perPage() }}</td>
                            <td>#{{ $order->order_id }}</td>
                            <td>
                                @if($order->image)
                                    <img src="{{ asset('storage/' . $order->image) }}" class="order-img" alt="{{ $order->product_name }}">
                                @else
                                    <img src="https://placehold.co/55x55/cccccc/666666?text=Order" class="order-img" alt="No image">
                                @endif
                            </td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->product_name }}</td>
                            <td>{{ $order->quantity }}</td>
                            <td>{{ Str::limit($order->address, 30) }}</td>
                            <td>{{ $order->created_at->format('Y-m-d') }}</td>
                            <td>
                                <div class="status-wrapper">
                                    @php
                                        $statusClass = 'badge-';
                                        $statusText = ucfirst($order->status);
                                        if ($order->status === 'completed') {
                                            $statusClass .= 'completed';
                                        } elseif ($order->status === 'pending') {
                                            $statusClass .= 'pending';
                                        } else {
                                            $statusClass .= 'cancelled';
                                        }
                                    @endphp
                                    <span class="badge {{ $statusClass }}"
                                          onclick="toggleMenu(this)">{{ $statusText }}</span>
                                    <div class="status-menu">
                                        <div class="menu-pending" onclick="setStatus(this, {{ $order->id }}, 'pending')">Pending</div>
                                        <div class="menu-completed" onclick="setStatus(this, {{ $order->id }}, 'completed')">Completed</div>
                                        <div class="menu-cancelled" onclick="setStatus(this, {{ $order->id }}, 'cancelled')">Cancelled</div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" style="text-align:center;">No orders found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="pagination-wrapper">
                    {{ $orders->links('pagination::bootstrap-4') }}
                </div>
            </div>

        </div>
    </div>

    <script>
        function toggleMenu(el) {
            const menu = el.nextElementSibling;
            document.querySelectorAll('.status-menu').forEach(m => m.style.display = 'none');
            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        function setStatus(item, orderId, status) {
            const wrapper = item.closest('.status-wrapper');
            const badge = wrapper.querySelector('.badge');
            const menu = wrapper.querySelector('.status-menu');

            badge.innerText = 'Updating...';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            fetch(`/orders/${orderId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw new Error(err.message || 'Failed to update status');
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    badge.className = 'badge';

                    if (status === 'delivered') {
                        badge.classList.add('badge-delivered');
                        badge.innerText = 'Delivered';
                    } else if (status === 'pending') {
                        badge.classList.add('badge-pending');
                        badge.innerText = 'Pending';
                    } else {
                        badge.classList.add('badge-cancelled');
                        badge.innerText = 'Cancelled';
                    }

                    menu.style.display = 'none';

                    showMessage('Order status updated successfully', 'success');

                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    badge.innerText = 'Error';
                    showMessage(data.message || 'Failed to update order status', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                badge.innerText = 'Error';
                showMessage(error.message || 'An error occurred while updating status', 'error');
            });
        }

        function showMessage(message, type) {
            const messageDiv = document.createElement('div');
            messageDiv.style.cssText = `
                background: ${type === 'success' ? '#d4edda' : '#f8d7da'};
                border: 1px solid ${type === 'success' ? '#c3e6cb' : '#f5c6cb'};
                border-radius: 8px;
                padding: 12px;
                margin-bottom: 20px;
                color: ${type === 'success' ? '#155724' : '#721c24'};
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 9999;
                min-width: 300px;
            `;
            messageDiv.textContent = message;
            document.body.appendChild(messageDiv);

            setTimeout(() => {
                messageDiv.remove();
            }, 3000);
        }

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.status-wrapper')) {
                document.querySelectorAll('.status-menu').forEach(m => m.style.display = 'none');
            }
        });
    </script>
</body>
</html>