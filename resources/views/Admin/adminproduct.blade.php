@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --green-primary: #12c766;
            --text-light: #999;
            --text-green: #0ea85a;
            --text-white: #fff;
            --text-black: #000;
            --text-gray: #666;
            --bg-white: #ffffff;
            --bg-hover: #f3fdfa;
            --border-light: #ddd;
            --btn-hover: #fff400;
            --bg-table: #12c766;
            --badge-active-bg: #e6f7ea;
            --badge-active-color: #1e7e34;
            --badge-inactive-bg: #fdecea;
            --badge-inactive-color: #b71c1c;
            --shadow-card: 0 10px 30px rgba(0,0,0,0.1);
        }
    
        .admin-header{
            color: var(--green-primary);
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
            box-shadow: var(--shadow-card);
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
            color: var(--text-green);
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
            background: var(--btn-hover);
        }
    
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 13px;
        }
    
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            vertical-align: middle;
        }
    
        table th {
            background: var(--bg-table);
            color: var(--text-white);
            font-weight: 600;
        }
    
        table tr:hover {
            background: var(--bg-hover);
        }
    
        .product-img {
            width: 55px;
            height: 55px;
            border-radius: 10px;
            border: 1px solid var(--border-light);
            object-fit: cover;
        }
    
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
        }
    
        .active {
            background: var(--badge-active-bg);
            color: var(--badge-active-color);
        }
    
        .inactive {
            background: var(--badge-inactive-bg);
            color: var(--badge-inactive-color);
        }
    
        .actions i {
            margin-right: 10px;
            cursor: pointer;
        }
    
        .delete {
            color: red;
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
            /* border-color: var(--text-black); */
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
            <h3>Products Management</h3>
        </div>
    
        <div class="content">
    
            @if(session('success'))
                <div style="background: #d4edda; border: 1px solid #c3e6cb; border-radius: 8px; padding: 12px; margin-bottom: 20px; color: #155724;">
                    {{ session('success') }}
                </div>
            @endif
    
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-box"></i></div>
                    <div class="stat-info">
                        <h4>{{ $totalProducts }}</h4>
                        <p>Total Products</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $activeProducts }}</h4>
                        <p>Active Products</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $inactiveProducts }}</h4>
                        <p>Inactive Products</p>
                    </div>
                </div>
    
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-info">
                        <h4>{{ $outOfStock }}</h4>
                        <p>Out of Stock</p>
                    </div>
                </div>
    
            </div>
    
            <div class="card">
    
                <div class="card-header">
                    <h3>Product Management</h3>
                    <a href="{{ route('Admin.product.create') }}" class="add-btn">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                </div>
    
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
    
                    <tbody>
                        @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="product-img">
                                @else
                                    <img src="https://placehold.co/60x60/cccccc/666666?text=Product" class="product-img">
                                @endif
                            </td>
                            <td>{{ $product->name }}</td>
                            <td>{{ Str::limit($product->description, 60) }}</td>
                            <td>₹{{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <span class="badge {{ $product->status == 'active' ? 'active' : 'inactive' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </td>
                            <td class="actions">
                                <a href="{{ route('Admin.product.edit', $product->id) }}" style="color: #007bff; text-decoration: none;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('Admin.product.destroy', $product->id) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure you want to delete this product?');">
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
                            <td colspan="8" style="text-align:center;">No products found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
    
                <div class="pagination-wrapper">
                    {{ $products->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')