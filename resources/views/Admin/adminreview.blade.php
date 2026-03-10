@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reviews</title>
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
            --primary-green-light: #f3fdfa;
            --border-bottom: #eeeeee;
            --text-gray-dark: #333333;
            --bg-hover: #f3fdfa;
            --bg-color: #12c766;
            --text-yellow: #ffc107;
            --text-thumb: #e9ecef;
            --btn-delate: #dc3545;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .admin-header{
            color: var(--primary);
        }

        .card h3{
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .reviews-container {
            display: block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table th,
        table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-bottom);
            text-align: left;
            font-size: 14px;
        }

        table th {
            background: var(--bg-color);
            font-weight: 600;
            color: var(--text-white);
            /* border-bottom: 2px solid var(--border); */
        }

        table tr:hover {
            background: var(--bg-hover);
        }

        table td img {
            width: 45px;
            height: 45px;
            border-radius: 6px;
            object-fit: cover;
        }

        .review-card {
            background: transparent;
            border-radius: 0;
            padding: 0;
            box-shadow: none;
            border: none;
            transition: all 0.3s ease;
            display: table-row;
            align-items: center;
            gap: 0;
            justify-content: space-between;
        }

        .review-card:last-child {
            border-bottom: none;
        }

        .review-card:hover {
            box-shadow: none;
            transform: none;
            background: var(--bg-color);
        }

        .review-header {
            display: contents;
        }

        .reviewer-info {
            flex: initial;
            min-width: initial;
        }

        .reviewer-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--text-gray-dark);
        }

        .review-date {
            font-size: 11px;
            color: var(--text-gray);
            margin-top: 3px;
            display: block;
        }

        .rating-display {
            font-size: 14px;
            color: var(--text-yellow);
            margin: 0;
            flex: initial;
            white-space: nowrap;
        }

        .product-info {
            background: transparent;
            padding: 0;
            border-radius: 0;
            margin: 0;
            font-size: 12px;
            display: inline-flex;
            gap: 8px;
            align-items: center;
            flex: initial;
        }

        .product-image-thumb {
            width: 45px;
            height: 45px;
            min-width: 45px;
            background: var(--text-thumb);
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-image-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-details {
            flex: 1;
        }

        .product-name {
            font-weight: 600;
            color: var(--text-gray-dark);
            font-size: 13px;
        }

        .review-text {
            color: var(--text-gray);
            line-height: 1.4;
            font-size: 13px;
            margin: 0;
            flex: initial;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 250px;
        }

        .review-actions {
            display: inline-flex;
            gap: 10px;
            margin-top: 0;
            padding-top: 0;
            border-top: none;
            flex: initial;
        }

        .btn {
            flex: initial;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 12px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            white-space: nowrap;
        }

        .btn-delete {
            color: var(--btn-delate);
            background: none;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-gray);
        }

        .empty-state-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }

        .empty-state p {
            font-size: 16px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--primary-green-light);
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px var(--box-shadow);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-info h3 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .stat-info p {
            font-size: 13px;
            color: var(--text-gray);
        }

        @media (max-width: 768px) {
            .reviews-container {
                grid-template-columns: 1fr;
            }
            
            .review-card {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .reviewer-info,
            .rating-display,
            .product-info,
            .review-text,
            .review-actions {
                flex: 1 !important;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Manage Reviews</h3>
        </div>

        <div class="content">
            <div class="stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $totalReviews }}</h3>
                        <p>Total Reviews</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ $productsWithReviews }}</h3>
                        <p>Products Reviewed</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-smile"></i>
                    </div>
                    <div class="stat-info">
                        <h3>{{ number_format($averageRating, 1) }}</h3>
                        <p>Average Rating</p>
                    </div>
                </div>
            </div>

            @if($reviews->count() > 0)
                <div class="card">
                    <h3>All Customer Reviews</h3>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Reviewer</th>
                                    <th>Rating</th>
                                    <th>Product</th>
                                    <th>Review Message</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reviews as $review)
                                    <tr>
                                        <td><strong>{{ $review->id }}</strong></td>
                                        <td>
                                            <strong>{{ $review->user->name }}</strong><br>
                                            <small style="color: #999;">{{ $review->user->email ?? 'N/A' }}</small>
                                        </td>
                                        <td>
                                            @for($i=1; $i<=5; $i++)
                                                @if($i <= $review->rating)
                                                    ⭐
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                            <span style="color: #333; font-size: 12px; margin-left: 4px;">{{ $review->rating }}/5</span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px; align-items: center;">
                                                <div class="product-image-thumb">
                                                    @if($review->product && $review->product->image)
                                                        <img src="{{ asset('storage/' . $review->product->image) }}" alt="{{ $review->product->name }}">
                                                    @else
                                                        <div style="width: 100%; height: 100%; background: #ddd; display: flex; align-items: center; justify-content: center; color: #999; font-size: 10px;">N/A</div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <strong>{{ $review->product->name ?? 'N/A' }}</strong><br>
                                                    <!-- @if($review->product)
                                                        <small style="color: #999;">ID:{{ $review->product_id }}</small>
                                                    @endif -->
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if($review->review)
                                                <span title="{{ $review->review }}">{{ Str::limit($review->review, 50) }}</span>
                                            @else
                                                <em style="color: #999;">No review text</em>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $review->created_at->format('M d, Y') }}</small><br>
                                            <small style="color: #999;">{{ $review->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.review.delete', $review->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this review?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete" title="Delete review">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="alert alert-info" role="alert">
                    <strong>No reviews found.</strong> There are currently no customer reviews.
                </div>
            @endif
        </div>
    </div>
</body>
</html>
