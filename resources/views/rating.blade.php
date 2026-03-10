@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rating-review</title>
    <style>
        :root{
            --text-gray: #333333;
            --text-gray-light: #666666;
            --text-green: #155724;
            --text: #6c757d;
            --text-light: #dddddd;
            --text-yellow: #ffc107;
            --text-white-light: #999999;
            --text-white-dark: #555555;
            --text-white: #ffffff;
    
            --bg-primary: #12c766;
            --bg-green-light: #d4edda;
            --bg-blue-light: #e9ecef;
            --bg-white: #ffffff;
            --background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    
            --border-primary: #12c766;
            --border-secondary: #f0f0f0;
        }
    
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
    
        body {
            min-height: 100vh;
        }
    
        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
    
        .page-header {
            text-align: center;
            margin-bottom: 50px;
            animation: fadeInDown 0.8s ease-out;
        }
    
        .page-header h1 {
            font-size: 42px;
            font-weight: 700;
            color: var(--text-gray);
            margin-bottom: 10px;
        }
    
        .page-header p {
            font-size: 16px;
            color: var(--text-gray-light);
        }
    
        .alert-success {
            background: var(--bg-primary);
            color: var(--text-white);
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(18, 199, 102, 0.2);
            animation: slideInTop 0.6s ease-out;
        }
    
        .section-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-gray);
            margin-bottom: 25px;
            padding-bottom: 10px;
            border-bottom: 3px solid var(--border-primary);
            display: inline-block;
        }
    
        .orders-section {
            margin-bottom: 50px;
        }
    
        .orders-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
    
        .order-card {
            background: var(--bg-white);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            border: 1px solid var(--border-secondary);
            animation: fadeInUp 0.6s ease-out;
        }
    
        .order-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
    
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }
    
        .product-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-gray);
            margin-bottom: 10px;
        }
    
        .order-info {
            font-size: 13px;
            color: var(--text-gray-light);
            line-height: 1.8;
            margin-bottom: 15px;
        }
    
        .order-info strong {
            color: var(--text-gray-light);
        }
    
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    
        .badge-delivered {
            background: var(--bg-green-light);
            color: var(--text-green);
        }
    
        .order-action {
            display: flex;
            gap: 10px;
        }
    
        .btn-review {
            background: var(--bg-primary);
            color: var(--bg-white);
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(18, 199, 102, 0.2);
        }
    
        .btn-review:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(18, 199, 102, 0.3);
            text-decoration: none;
            color: var(--bg-white);
        }
    
        .btn-disabled {
            background: var(--bg-blue-light);
            color: var(--text);
            cursor: not-allowed;
            opacity: 0.7;
        }
    
        .btn-disabled:hover {
            transform: none;
            box-shadow: none;
        }
    
        .review-form-section {
            background: var(--bg-white);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-secondary);
        }
    
        .form-group {
            margin-bottom: 20px;
        }
    
        .form-group label {
            font-weight: 700;
            color: var(--text-gray);
            margin-bottom: 10px;
            display: block;
        }
    
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid var(--bg-blue-light);
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
        }
    
        .form-control:focus {
            outline: none;
            border-color: var(--border-primary);
            box-shadow: 0 0 0 3px rgba(18, 199, 102, 0.1);
        }
    
        .star-rating {
            display: flex;
            gap: 10px;
            font-size: 40px;
            margin-bottom: 20px;
        }
    
        .star {
            cursor: pointer;
            color: var(--text-light);
            transition: all 0.2s ease;
            user-select: none;
        }
    
        .star:hover,
        .star.hover {
            color: var(--text-yellow);
            transform: scale(1.2);
        }
    
        .star.active {
            color: var(--text-yellow);
        }
    
        .rating-value {
            display: inline-block;
            margin-left: 15px;
            font-weight: 600;
            color: var(--text-gray);
            padding: 8px 15px;
            background: var(--border-secondary);
            border-radius: 6px;
            min-width: 150px;
        }
    
        .btn-submit {
            background: var(--bg-primary);
            color: var(--text-white);
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(18, 199, 102, 0.2);
        }
    
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(18, 199, 102, 0.3);
        }
    
        .reviews-section {
            margin-top: 40px;
        }
    
        .reviews-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
    
        .review-card {
            background: var(--bg-white);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            border-left: 4px solid var(--border-primary);
            transition: all 0.3s ease;
        }
    
        .review-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
    
        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
    
        .reviewer-name {
            font-weight: 700;
            color: var(--text-gray);
            font-size: 16px;
        }
    
        .review-date {
            font-size: 12px;
            color: var(--text-White-light);
        }
    
        .review-rating {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--text-yellow);
        }
    
        .review-text {
            color: var(--text-white-dark);
            line-height: 1.6;
            font-size: 14px;
        }
    
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-white-light);
        }
    
        .empty-state p {
            font-size: 16px;
            margin-bottom: 15px;
        }
    
        .login-prompt {
            background: var(--background);
            border-radius: 15px;
            padding: 40px;
            text-align: center;
        }
    
        .login-prompt p {
            font-size: 18px;
            color: var(--text-gray-light);
            margin-bottom: 20px;
        }
    
        .login-prompt a {
            background: var(--bg-primary);
            color: var(--bg-white);
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(18, 199, 102, 0.2);
            transition: all 0.3s ease;
        }
    
        .login-prompt a:hover {
            transform: translateY(-2px);
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(18, 199, 102, 0.3);
        }
    
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    
        @keyframes slideInTop {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    
        @media (max-width: 900px) {
            .container {
                margin: 30px auto;
                padding: 16px;
            }

            .page-header {
                margin-bottom: 40px;
            }
        }

        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 14px;
            }

            .page-header h1 {
                font-size: 32px;
            }
    
            .page-header h2 {
                font-size: 28px;
            }

            .orders-list {
                grid-template-columns: 1fr;
                gap: 18px;
            }
    
            .section-title {
                font-size: 20px;
            }

            .order-card {
                padding: 18px;
            }

            .review-form-section {
                padding: 20px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .star-rating {
                font-size: 32px;
                gap: 8px;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin: 16px auto;
                padding: 12px;
            }

            .page-header {
                margin-bottom: 28px;
            }

            .page-header h1,
            .page-header h2 {
                font-size: 24px;
            }

            .page-header p {
                font-size: 14px;
            }

            .alert-success {
                padding: 12px 15px;
                margin-bottom: 20px;
                font-size: 14px;
            }

            .section-title {
                font-size: 17px;
            }

            .orders-list {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .order-card {
                padding: 14px;
                border-radius: 12px;
            }

            .product-name {
                font-size: 16px;
            }

            .order-info {
                font-size: 12px;
            }

            .order-action {
                flex-direction: column;
                gap: 8px;
            }

            .btn-review {
                width: 100%;
                padding: 10px 15px;
                font-size: 13px;
                text-align: center;
            }

            .review-form-section {
                padding: 16px;
                margin-bottom: 30px;
                border-radius: 12px;
            }

            .form-group {
                margin-bottom: 14px;
            }

            .form-group label {
                font-size: 14px;
                margin-bottom: 8px;
            }

            .form-control {
                padding: 10px 12px;
                font-size: 13px;
                border-radius: 6px;
            }

            .star-rating {
                font-size: 28px;
                gap: 6px;
            }

            .rating-value {
                font-size: 12px;
                padding: 6px 12px;
                margin-left: 10px;
                min-width: 120px;
            }

            .btn-submit {
                width: 100%;
                padding: 11px 20px;
                font-size: 14px;
                border-radius: 6px;
            }

            .review-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }

            .reviewer-name {
                font-size: 14px;
            }

            .review-date {
                font-size: 11px;
            }

            .review-text {
                font-size: 13px;
            }

            .login-prompt {
                padding: 28px 16px;
                border-radius: 12px;
            }

            .login-prompt p {
                font-size: 15px;
                margin-bottom: 16px;
            }

            .login-prompt a {
                padding: 10px 24px;
                font-size: 13px;
            }
        }

        @media (max-width: 360px) {
            .page-header h1,
            .page-header h2 {
                font-size: 20px;
            }

            .section-title {
                font-size: 15px;
            }

            .container {
                padding: 10px;
            }

            .order-card {
                padding: 12px;
            }

            .review-form-section {
                padding: 14px;
            }

            .star-rating {
                font-size: 24px;
            }

            .btn-review,
            .btn-submit,
            .login-prompt a {
                padding: 10px 16px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h2>Ratings & Reviews</h2>
        </div>
    
        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif
    
    
        @auth
            {{-- Show User's Orders --}}
            <div class="orders-section">
                <h2 class="section-title">Your Orders</h2>
                
                @if(isset($userOrders) && $userOrders->count() > 0)
                    <div class="orders-list">
                        @foreach($userOrders as $order)
                            <div class="order-card">
                                <div class="product-name">{{ $order->product_name }}</div>
                                <div class="order-info">
                                    <div><strong>Order ID:</strong> {{ $order->order_id }}</div>
                                    <div><strong>Status:</strong> <span class="badge badge-completed">{{ ucfirst($order->status) }}</span></div>
                                    <div><strong>Quantity:</strong> {{ $order->quantity }}</div>
                                </div>
                                <div class="order-action">
                                    @if($order->status === 'completed')
                                        @php
                                            $alreadyReviewed = isset($reviews) && $reviews->where('product_id', $order->product_id)->where('user_id', auth()->id())->count() > 0;
                                        @endphp
                                        @if($alreadyReviewed)
                                            <button class="btn-review btn-disabled" disabled>Already Rated</button>
                                        @else
                                            <button type="button" class="btn-review btn-rate-product" data-product-id="{{ $order->product_id }}" data-product-name="{{ $order->product_name }}">Rate this Product</button>
                                        @endif
                                    @else
                                        <button class="btn-review btn-disabled" disabled>Not Completed Yet</button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <p>No orders found yet</p>
                        <p>Purchase a product to write a review</p>
                        <a href="{{ route('shope') }}" class="btn-review">Shop Now</a>
                    </div>
                @endif
            </div>
        @else
            <div class="login-prompt">
                <p>Please login to view your orders and write reviews</p>
                <a href="{{ route('login') }}">Login Now</a>
            </div>
        @endauth
    
        @if(isset($product))
            <div class="review-form-section" id="ratingFormSection" style="display: none;">
                <h2 class="section-title"><span id="formProductName">{{ $product->name }}</span></h2>
    
                {{-- Add Review Form --}}
                @auth
                <form action="{{ route('review.store') }}" method="POST" id="ratingForm">
                    @csrf
    
                    <input type="hidden" name="product_id" id="formProductId" value="{{ $product->id }}">
    
                    <div class="form-group">
                        <label for="rating">Your Rating *</label>
                        <div style="display: flex; align-items: center;">
                            <span class="rating-value">
                                <span id="ratingValue">0</span>/5 Stars
                            </span>
                            <div class="star-rating" id="starRating">
                                @for($i = 5; $i >= 1; $i--)
                                    <span class="star" data-rating="{{ $i }}" title="{{ $i }} Star">★</span>
                                @endfor
                            </div>
                        </div>
                        <input type="hidden" name="rating" id="ratingInput" required>
                    </div>
    
                    <div class="form-group">
                        <label for="review">Your Review</label>
                        <textarea name="review" id="review" class="form-control" rows="5" placeholder="Share your experience with this product..."></textarea>
                    </div>
    
                    <button type="submit" class="btn-submit">Submit Review</button>
                </form>
                @endif
            </div>
    
            <script>
                // Interactive Star Rating
                const stars = document.querySelectorAll('#starRating .star');
                const ratingInput = document.getElementById('ratingInput');
                const ratingValue = document.getElementById('ratingValue');
    
                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = this.getAttribute('data-rating');
                        ratingInput.value = rating;
                        ratingValue.textContent = rating;
                        
                        // Update active stars
                        stars.forEach(s => {
                            if (s.getAttribute('data-rating') <= rating) {
                                s.classList.add('active');
                            } else {
                                s.classList.remove('active');
                            }
                        });
                    });
    
                    // Hover effect
                    star.addEventListener('mouseenter', function() {
                        const rating = this.getAttribute('data-rating');
                        stars.forEach(s => {
                            if (s.getAttribute('data-rating') <= rating) {
                                s.classList.add('hover');
                            } else {
                                s.classList.remove('hover');
                            }
                        });
                    });
                });
    
                // Remove hover effect when mouse leaves the rating
                document.getElementById('starRating').addEventListener('mouseleave', function() {
                    stars.forEach(s => s.classList.remove('hover'));
                });
    
                // Form validation
                document.querySelector('form').addEventListener('submit', function(e) {
                    if (!ratingInput.value) {
                        e.preventDefault();
                        alert('Please select a rating before submitting!');
                        return false;
                    }
                });

                // Handle "Rate this Product" button clicks
                document.querySelectorAll('.btn-rate-product').forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const productId = this.getAttribute('data-product-id');
                        const productName = this.getAttribute('data-product-name');
                        
                        // Update the form with product details
                        document.getElementById('formProductId').value = productId;
                        document.getElementById('formProductName').textContent = productName;
                        
                        // Reset rating
                        document.getElementById('ratingInput').value = '';
                        document.getElementById('ratingValue').textContent = '0';
                        stars.forEach(s => s.classList.remove('active', 'hover'));
                        
                        // Reset review text
                        document.getElementById('review').value = '';
                        
                        // Show the form section and scroll to it
                        const formSection = document.getElementById('ratingFormSection');
                        formSection.style.display = 'block';
                        formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                });
            </script>
    
            <!-- {{-- Show Reviews --}}
            <div class="reviews-section">
                <h2 class="section-title"> Customer Reviews</h2>
    
                @if(isset($reviews) && $reviews->count() > 0)
                    <div class="reviews-list">
                        @foreach($reviews as $review)
                            <div class="review-card">
                                <div class="review-header">
                                    <span class="reviewer-name">👤 {{ $review->user->name }}</span>
                                    <span class="review-date">{{ $review->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="review-rating">
                                    @for($i=1; $i<=5; $i++)
                                        @if($i <= $review->rating)
                                            ⭐
                                        @else
                                            ☆
                                        @endif
                                    @endfor
                                </div>
                                <div class="review-text">{{ $review->review }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <p>No reviews yet. Be the first to review this product! 🎉</p>
                    </div>
                @endif
            </div>
        @endif -->
    
    </div>
</body>
</html>

@include('layout.footer')