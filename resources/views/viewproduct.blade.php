@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Product</title>

    <!-- Google Font -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
         * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary-color: #12c766;
            --primary-hover: #fff400;
            --secondary-color: #007bff;

            --body-bg: #f4f4f4;
            --card-bg: #ffffff;
            --image-bg: #f1f1f1;

            --text-dark: #000000;
            --text-main: #333333;
            --text-light: #555555;
            --text-gray: #999999;
            --text-muted: #666666;
            --text-white: #ffffff;
            --text-yellow: #ffc107;

            --border-color: #dddddd;
            --box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            --box-shadow-alert: 0 4px 15px rgba(18, 199, 102, 0.2);
            --box-shadow-review: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--body-bg);
        }

        /* MAIN CONTAINER */
        .product-container {
            max-width: 1100px;
            margin: auto;
            background: var(--card-bg);
            border-radius: 18px;
            padding: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            box-shadow: var(--box-shadow);
        }

        /* IMAGE */
        .product-image img {
            width: 100%;
            border-radius: 16px;
            border: 1px solid var(--border-color);
        }

        /* DETAILS */
        .product-details h2 {
            font-size: 28px;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .product-details .bold {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .price {
            font-size: 24px;
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .description {
            font-size: 14px;
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 25px;
        }

        /* QUANTITY */
        .qty-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .qty-box button {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: none;
            background: var(--primary-color);
            color: var(--text-white);
            font-size: 18px;
            cursor: pointer;
            transition: 0.2s;
        }

        .qty-box button:active {
            transform: scale(0.95);
        }

        .qty-box span {
            font-size: 16px;
            min-width: 20px;
            text-align: center;
            font-weight: 600;
        }

        /* BUTTON */
        .add-cart-btn,
        .add-wishlist-btn {
            padding: 12px 35px;
            border-radius: 30px;
            border: none;
            background: var(--primary-color);
            color: var(--text-white);
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            margin-right: 10px;
            margin-bottom: 10px;
            display: inline-block;
        }

        .add-cart-btn:hover,
        .add-wishlist-btn:hover {
            background: var(--primary-hover);
            color: var(--text-dark);
        }

        .stock{
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 15px;
        }

        .stock span{
            color: var(--secondary-color);
            font-weight: 600;
        }

        /* TABLET - 768px and below */
        @media (max-width: 768px) {
            .product-container {
                grid-template-columns: 1fr;
                padding: 30px 20px;
                gap: 30px;
                margin-left: 10px;
                margin-right: 10px;
                border-radius: 14px;
            }

            .product-details h2 {
                font-size: 24px;
            }

            .price {
                font-size: 22px;
            }

            .add-cart-btn,
            .add-wishlist-btn {
                width: 100%;
                padding: 14px 20px;
                margin-right: 0;
                margin-bottom: 12px;
            }
        }

        /* MOBILE - 480px and below */
        @media (max-width: 480px) {
            .product-container {
                padding: 20px 15px;
                gap: 20px;
                margin-left: 5px;
                margin-right: 5px;
                border-radius: 12px;
            }

            .product-image img {
                border-radius: 12px;
            }

            .product-details h2 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .price {
                font-size: 20px;
                margin-bottom: 12px;
            }

            .stock {
                font-size: 12px;
                margin-bottom: 12px;
            }

            .qty-box {
                margin-bottom: 15px;
                gap: 8px;
            }

            .qty-box button {
                width: 28px;
                height: 28px;
                font-size: 16px;
            }

            .qty-box span {
                font-size: 14px;
            }

            .add-cart-btn,
            .add-wishlist-btn {
                width: 100%;
                padding: 12px 15px;
                font-size: 14px;
            }
        }

        /* EXTRA SMALL - 360px and below */
        @media (max-width: 360px) {
            .product-container {
                padding: 15px 10px;
                margin-left: 0;
                margin-right: 0;
            }

            .product-details h2 {
                font-size: 18px;
            }

            .price {
                font-size: 18px;
            }

            .stock {
                font-size: 11px;
            }

            .qty-box button {
                width: 26px;
                height: 26px;
                font-size: 14px;
            }

            .qty-box span {
                font-size: 12px;
            }

            .add-cart-btn,
            .add-wishlist-btn {
                font-size: 12px;
                padding: 10px 12px;
            }
        }

        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alert-success {
            color: white;
            box-shadow: var(--box-shadow-alert);
        }

        .review-section{
            max-width: 1200px;
            margin: auto; 
            padding: 20px;
        }
        
        .review-section h2{
            font-size: 28px; 
            font-weight: 700; 
            margin-bottom: 30px;
            color: var(--primary-color);
        }
        
        .review-section p{
            color: var(--text-gray);
            text-align: center; 
            padding: 40px 20px;
        }

        .review-grid{
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
            margin-bottom: 40px;
        }

        @media (max-width: 768px) {
            .review-section {
                margin: 40px 10px;
                padding: 15px;
            }

            .review-section h2 {
                font-size: 24px;
                margin-bottom: 25px;
            }

            .review-section p {
                padding: 30px 15px;
                font-size: 14px;
            }

            .review-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .review-section {
                margin: 30px 5px;
                padding: 12px;
            }

            .review-section h2 {
                font-size: 20px;
                margin-bottom: 20px;
            }

            .review-section p {
                padding: 25px 10px;
                font-size: 12px;
            }

            .review-grid {
                gap: 12px;
            }
        }

        .review-group{
            background: var(--text-white); 
            border-radius: 12px; 
            padding: 20px;
            box-shadow: var(--box-shadow-review);
            transition: 0.2s;
        }

        .review-group:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .review-group p{
            color: var(--text-light); 
            line-height: 1.6; 
            font-size: 14px;
        }

        .review-text{
            display: flex;
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 12px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .review-text strong{
            color: var(--text-main); 
            font-size: 16px;
        }

        .review-text span{
            color: var(--text-gray);
            font-size: 12px;
            white-space: nowrap;
        }

        .star{
            font-size: 18px; 
            color: var(--text-yellow); 
            margin-bottom: 10px;
        }

        @media (max-width: 480px) {
            .review-group {
                padding: 15px;
            }

            .review-group p {
                font-size: 12px;
                line-height: 1.5;
            }

            .review-text strong {
                font-size: 14px;
            }

            .review-text span {
                font-size: 11px;
            }

            .star {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
<br><br><br>

    <!-- {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif -->

    <div class="product-container">

        <!-- PRODUCT IMAGE -->
        <div class="product-image">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
            @else
                <img src="https://placehold.co/500x400/cccccc/666666?text=Product+Image" alt="Product Image">
            @endif
        </div>

        <!-- PRODUCT DETAILS -->
        <div class="product-details">
            <h2>{{ $product->name }}</h2>
            <div class="bold">
                {{ $product->description }}
            </div>
            <div class="price">₹<span id="totalPrice">{{ number_format($product->price, 2) }}</span></div>

            <!-- STOCK INFO -->
            <div class="stock">
                <strong>Stock Available:</strong> <span>{{ $product->stock }}</span> units
            </div>

            <!-- QUANTITY -->
            <div class="qty-box">
                <button type="button" onclick="changeQty(-1)">−</button>
                <span id="qty">1</span>
                <button type="button" onclick="changeQty(1)">+</button>
            </div>

            <!-- BUTTON -->
            <button class="add-cart-btn" onclick="addToCart()"> <i class="fa-solid fa-cart-shopping"></i> Add to Cart</button>
            <button class="add-wishlist-btn" onclick="addToWishlist()"><i class='fas fa-heart'></i> Add to wishlist</button>
        </div>
    </div>

    <div class="review-section">
        <h2>Customer Reviews</h2>
        
        @if($reviews && $reviews->count() > 0)
            <div class="review-grid">
                @foreach($reviews as $review)
                    <div class="review-group">
                        <div class="review-text">
                            <strong>{{ $review->user->name }}</strong>
                            <span>{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="star">
                            @for($i=1; $i<=5; $i++)
                                @if($i <= $review->rating)
                                    ⭐
                                @else
                                    ☆
                                @endif
                            @endfor
                        </div>
                        <p>{{ $review->review }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p>No reviews yet. Be the first to review this product! </p>
        @endif
    </div>

    <script>
        let qty = 1;
        const basePrice = {{ $product->price }};
        const maxStock = {{ $product->stock }};
        const productId = {{ $product->id }};

        function changeQty(val) {
            qty += val;
            if (qty < 1) qty = 1;
            if (qty > maxStock) qty = maxStock;

            document.getElementById("qty").innerText = qty;
            document.getElementById("totalPrice").innerText = (basePrice * qty).toFixed(2);
        }

        function addToCart() {
            if (qty > maxStock) {
                alert('Quantity exceeds available stock!');
                return false;
            }

            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: qty
                })
            })
            .then(response => {
                const ct = response.headers.get('content-type') || '';
                if (!ct.includes('application/json')) {
                    return response.text().then(text => { throw { status: response.status, text }; });
                }
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    // Redirect to cart page
                    window.location.href = '/cart';
                }
            })
            .catch(error => {
                if (error && error.status === 401) {
                    alert('Please login to add to cart');
                    window.location.href = '{{ route("login") }}';
                    return;
                }

                if (error && error.text) {
                    console.error('Non-JSON response from server:', error.text);
                    alert('Unexpected response from server.');
                    return;
                }

                console.error('Error:', error);
                alert(error.message || 'Error adding to cart');
            });
        }

        function addToWishlist() {
            if (qty > maxStock) {
                alert('Quantity exceeds available stock!');
                return false;
            }

            fetch('{{ route("wishlist.add") }}', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => {
                const ct = response.headers.get('content-type') || '';
                if (!ct.includes('application/json')) {
                    return response.text().then(text => { throw { status: response.status, text }; });
                }
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    // Redirect to wishlist page
                    window.location.href = '/wishlist';
                }
            })
            .catch(error => {
                if (error && error.status === 401) {
                    alert('Please login to add to wishlist');
                    window.location.href = '{{ route("login") }}';
                    return;
                }

                if (error && error.text) {
                    console.error('Non-JSON response from server:', error.text);
                    alert('Unexpected response from server.');
                    return;
                }

                console.error('Error:', error);
                alert(error.message || 'Error adding to wishlist');
            });
        }
    </script>
</body>
</html>
<br><br><br>
@include('layout.footer')