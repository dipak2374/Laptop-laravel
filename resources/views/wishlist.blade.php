@include('layout.header')

<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root{
            --primary: #12c766;
            --secondary: #0ea85a;

            --bg-white: #fff;

            --light: #f4f4f4;
            --dark: #333;

            --primary-hover: #fff400;
            --text-black: #000;
            --text-white: #fff;
            --text-blared: #999;

            --border-color: #e0e0e0;
            --box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }

        body {
            background: var(--light);
        }

        h2 {
            margin-bottom: 20px;
            color: var(--secondary);
        }

        .wishlist-hero {
            color: var(--secondary);
            max-width: 1000px;
            margin: auto;
            padding: 0 15px;
        }

        .wishlist-container {
            max-width: 1000px;
            margin: auto;
            background: var(--bg-white);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--box-shadow);
        }

        .wishlist-item {
            display: grid;
            grid-template-columns: 80px 2fr 1fr auto auto;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-color);
        }

        .wishlist-item:last-child {
            border-bottom: none;
        }

        .wishlist-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border-color);
        }

        .wishlist-item h4 {
            font-size: 15px;
            color: var(--text-black);
            margin-bottom: 5px;
        }

        .wishlist-item p {
            font-size: 14px;
            color: var(--dark);
            font-weight: 600;
        }

        .add-cart-btn {
            padding: 8px 11px;
            border-radius: 20px;
            width: fit-content;
            border: none;
            background: var(--primary);
            color: var(--text-white);
            cursor: pointer;
            transition: 0.3s;
            font-size: 14px;
        }

        .add-cart-btn:hover {
            background: var(--primary-hover);
            color: var(--text-black);
        }

        .add-cart-btn i{
            width: 20px;
            font-size: 15px;
        }

        .shopping{
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background: var(--primary);
            color: var(--text-white);
            text-decoration: none;
            border-radius: 30px;
            transition: 0.3s;
        }

        .shopping:hover {
            color: var(--text-black);
            background: var(--primary-hover);
        }

        .remove-btn {
            background: none;
            border: none;
            color: red;
            cursor: pointer;
            font-size: 18px;
            transition: 0.2s;
        }

        .remove-btn:hover {
            font-size: 20px;
        }

        .empty-wishlist {
            text-align: center;
            padding: 50px 20px;
            color: var(--text-blared);
        }

        .empty-wishlist h3 {
            margin-bottom: 10px;
            font-size: 22px;
            color: var(--dark);
        }

        .empty-wishlist p {
            font-size: 14px;
            margin-bottom: 20px;
        }
        
        /* TABLET - 768px and below */
        @media (max-width: 768px) {
            .wishlist-container {
                padding: 20px;
                margin-left: 10px;
                margin-right: 10px;
                border-radius: 12px;
            }

            .wishlist-hero {
                padding: 0 10px;
            }

            .wishlist-item {
                grid-template-columns: 70px 1fr auto;
                gap: 12px;
                padding: 12px 0;
            }

            .wishlist-item img {
                width: 60px;
                height: 60px;
                grid-row: 1 / 4;
            }

            .wishlist-item h4 {
                font-size: 13px;
            }

            .wishlist-item p {
                font-size: 13px;
            }

            .add-cart-btn {
                grid-row: 1 / 4;
                width: auto;
                padding: 8px 10px;
                font-size: 12px;
            }

            .add-cart-btn i {
                width: 16px;
                font-size: 13px;
            }

            .remove-btn {
                grid-column: 3 / 4;
                grid-row: 1 / 2;
                justify-self: end;
                font-size: 16px;
            }

            .empty-wishlist {
                padding: 40px 15px;
            }

            .empty-wishlist h3 {
                font-size: 18px;
            }

            .empty-wishlist p {
                font-size: 13px;
            }

            h2 {
                font-size: 22px;
            }
        }

        /* MOBILE - 480px and below */
        @media (max-width: 480px) {
            .wishlist-container {
                padding: 16px;
                margin-left: 5px;
                margin-right: 5px;
                border-radius: 12px;
            }

            .wishlist-hero {
                padding: 0 10px;
                margin-left: 0;
                margin-right: 0;
            }

            .wishlist-item {
                grid-template-columns: 60px 1fr;
                gap: 10px;
                padding: 10px 0;
            }

            .wishlist-item img {
                width: 55px;
                height: 55px;
                grid-row: 1 / 3;
            }

            .wishlist-item h4 {
                font-size: 12px;
                margin: 0;
            }

            .wishlist-item p {
                font-size: 12px;
                margin: 3px 0 0 0;
            }

            .add-cart-btn {
                grid-column: 2 / 3;
                grid-row: 2 / 3;
                width: 100%;
                padding: 8px 10px;
                font-size: 11px;
                justify-self: start;
            }

            .add-cart-btn i {
                display: none;
            }

            .remove-btn {
                grid-column: 2 / 3;
                grid-row: 1 / 2;
                justify-self: end;
                font-size: 14px;
                padding: 0;
            }

            .empty-wishlist {
                padding: 35px 10px;
            }

            .empty-wishlist h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .empty-wishlist p {
                font-size: 12px;
                margin-bottom: 15px;
            }

            .shopping {
                padding: 12px 20px;
                font-size: 14px;
            }

            h2 {
                font-size: 20px;
                margin-bottom: 15px;
            }
        }

        /* EXTRA SMALL - 360px and below */
        @media (max-width: 360px) {
            .wishlist-container {
                padding: 12px;
                margin-left: 0;
                margin-right: 0;
            }

            .wishlist-item img {
                width: 50px;
                height: 50px;
            }

            .wishlist-item h4 {
                font-size: 11px;
            }

            .wishlist-item p {
                font-size: 11px;
            }

            .add-cart-btn {
                font-size: 10px;
            }

            .empty-wishlist {
                padding: 30px 10px;
            }

            .empty-wishlist h3 {
                font-size: 15px;
            }

            .empty-wishlist p {
                font-size: 11px;
            }

            .shopping {
                padding: 10px 15px;
                font-size: 12px;
            }

            h2 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

    <section class="wishlist-hero">
        <h2>My Wishlist</h2>
    </section>

    <div class="wishlist-container">
        @if($wishlist->count() > 0)
            @foreach($wishlist as $item)
                @php
                    $productId = $item->product_id;
                @endphp

                <div class="wishlist-item" id="item-{{ $productId }}">

                    @if($item->product && $item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}">
                    @else
                        <img src="https://placehold.co/100x100/cccccc/666666?text=Product">
                    @endif

                    <div>
                        <h4>{{ $item->product->name }}</h4>
                        <p>₹{{ number_format($item->product->price, 2) }}</p>
                    </div>

                    <!-- ADD TO CART -->
                    <button class="add-cart-btn" onclick="addToCart({{ $productId }})"> <i class="fa-solid fa-cart-shopping"></i> </button>

                    <!-- REMOVE -->
                    <button class="remove-btn" onclick="removeItem({{ $productId }})">✖</button>

                </div>
            @endforeach

        @else
            <div class="empty-wishlist">
                <h3>Your wishlist is empty</h3>
                <p>Start shopping to add items to your wishlist</p>
                <a href="{{ route('shope') }}" class="shopping">Continue Shopping</a>
            </div>
        @endif

    </div><br><br><br>

    <script>
        function changeQty(productId, val) {
            const qtyElement = document.getElementById('qty-' + productId);
            let currentQty = parseInt(qtyElement.innerText);
            currentQty += val;
    
            if (currentQty < 1) currentQty = 1;
    
            // Update in session via AJAX
            fetch('/wishlist/update', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: currentQty
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    qtyElement.innerText = currentQty;
    
                    // Get price from cart
                    const price = parseFloat(data.cart[productId].price);
                    const subTotal = price * currentQty;
    
                    // Update subtotal
                    document.getElementById('sub-' + productId).innerText = subTotal.toFixed(2);
    
                    // Update total
                    updateTotal(data.cart);
                }
            });
        }

        function addToCart(productId) {
            const btn = event.target.closest('.add-cart-btn');
            const originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    // Redirect to cart page
                    window.location.href = '/cart';
                }
            })
            .catch(error => {
                alert('Error adding to wishlist');
                console.error('Error:', error);
            });
        }

        function removeItem(productId) {
            if (confirm('Remove this item from wishlist?')) {
                fetch('/wishlist/remove/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('item-' + productId).remove();
    
                    if (Object.keys(data.wishlist).length === 0) {
                        location.reload();
                    } else {
                        updateTotal(data.wishlist);
                    }
                });
            }
        }
        function updateTotal(wishlist) {
            let total = 0;
            for (let productId in wishlist) {
                total += wishlist[productId].price * wishlist[productId].quantity;
            }
            document.getElementById('total').innerText = total.toFixed(2);
        }
    </script>

</body>
</html>

@include('layout.footer')