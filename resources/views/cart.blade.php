@include('layout.header')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart</title>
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
            --primary: #12c766;
            --primary-hover: #fff400;
            --page-bg: #f4f4f4;
            --container-bg: #ffffff;
            --text-dark: #111111;
            --text-muted: #555555;
            --text-success: #0ea85a;
            --text-white: #ffffff;
            --border-light: #eeeeee;
            --border-image: #dddddd;
            --danger: #ff0000;
            --shadow-card: 0 15px 40px rgba(0,0,0,0.15);
        }

        
        body {
            background: var(--page-bg);
        }

        h2 {
            margin-bottom: 20px;
            color: var(--text-success);
        }

        .cart-hero {
            color: var(--text-success);
            max-width: 1000px;
            margin: auto;
        }

        .cart-container {
            max-width: 1000px;
            min-height: 300px;
            max-height: 70vh;
            overflow-y: auto;
            margin: auto;
            background: var(--container-bg);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
        }

        .cart-item {
            display: grid;
            grid-template-columns: 80px 2fr 1fr 1fr 1fr auto;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border-light);
            font-size: 14px;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--border-image);
        }

        .cart-item h4 {
            font-size: 15px;
            color: var(--text-dark);
        }

        .qty {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty button {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: none;
            background: var(--primary);
            color: var(--text-white);
            cursor: pointer;
            font-size: 16px;
            transition: 0.2s;
        }

        .qty button:active {
            transform: scale(0.95);
        }

        .qty span {
            min-width: 20px;
            text-align: center;
            color: var(--text-dark);
            font-weight: 600;
        }

        .remove-btn {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-size: 18px;
            transition: 0.2s;
        }

        .remove-btn:hover {
            font-size: 20px;
        }

        .cart-total {
            text-align: right;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .checkout-btn {
            margin-top: 15px;
            padding: 12px 30px;
            border-radius: 30px;
            border: none;
            background: var(--primary);
            color: var(--text-white);
            cursor: pointer;
            font-size: 15px;
            float: right;
            text-decoration: none;
            transition: 0.3s;
        }

        .checkout-btn:hover {
            color: var(--text-dark);
            background: var(--primary-hover);
        }

        .shopping {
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
            color: var(--text-dark);
            background: var(--primary-hover);
        }

        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            color: #999;
        }

        .empty-cart h3 {
            margin-bottom: 10px;
            font-size: 22px;
            color: var(--text-muted);
        }

        .empty-cart p {
            font-size: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .cart-container {
                padding: 20px;
                margin: 15px;
                border-radius: 12px;
            }

            .empty-cart {
                padding: 40px 15px;
            }

            .empty-cart h3 {
                font-size: 18px;
            }

            .empty-cart p {
                font-size: 13px;
            }

            .cart-item {
                grid-template-columns: 70px 1fr auto;
                gap: 12px;
                padding: 12px 0;
            }

            .cart-item h4 {
                font-size: 13px;
                grid-column: 2 / 3;
            }

            .cart-item img {
                width: 60px;
                height: 60px;
                grid-row: 1 / 4;
            }

            .qty {
                gap: 6px;
                grid-column: 3 / 4;
                grid-row: 1 / 4;
                flex-direction: column;
                justify-content: center;
            }

            .qty button {
                width: 24px;
                height: 24px;
                font-size: 14px;
            }

            .qty span {
                font-size: 12px;
            }

            .remove-btn {
                grid-column: 3 / 4;
                grid-row: 1 / 2;
                justify-self: end;
                font-size: 16px;
            }

            .cart-item > div:not(.qty) {
                font-size: 13px;
            }

            .checkout-btn {
                width: 100%;
                float: none;
                padding: 14px 20px;
                font-size: 14px;
            }

            .cart-total {
                text-align: center;
                font-size: 16px;
                margin: 15px 0;
            }

            h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 480px) {
            .cart-container {
                padding: 16px;
                margin: 10px;
                max-height: 65vh;
            }

            .empty-cart {
                padding: 35px 10px;
            }

            .empty-cart h3 {
                font-size: 16px;
                margin-bottom: 8px;
            }

            .empty-cart p {
                font-size: 12px;
                margin-bottom: 15px;
            }

            .cart-hero {
                padding: 0 10px;
            }

            .cart-item {
                grid-template-columns: 60px 1fr;
                gap: 10px;
                padding: 10px 0;
            }

            .cart-item img {
                width: 55px;
                height: 55px;
                grid-row: 1 / 4;
            }

            .cart-item h4 {
                font-size: 12px;
                grid-column: 2 / 3;
                margin: 0;
            }

            .qty {
                gap: 4px;
                grid-column: 2 / 3;
            }

            .qty button {
                width: 22px;
                height: 22px;
                font-size: 12px;
                padding: 0;
            }

            .qty span {
                min-width: 18px;
                font-size: 11px;
            }

            .remove-btn {
                grid-column: 2 / 3;
                grid-row: 1 / 2;
                justify-self: end;
                padding: 0;
                font-size: 14px;
            }

            .cart-item > div:nth-child(3),
            .cart-item > div:nth-child(4) {
                display: none;
            }

            .cart-item > div:nth-child(5) {
                grid-column: 2 / 3;
                font-size: 12px;
                font-weight: 600;
                color: var(--text-success);
            }

            .checkout-btn {
                width: 100%;
                padding: 12px 15px;
                font-size: 13px;
                margin-top: 12px;
            }

            .cart-total {
                text-align: center;
                font-size: 15px;
                margin: 12px 0;
            }

            h2 {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .shopping {
                padding: 12px 20px;
                font-size: 14px;
            }
        }

        @media (max-width: 360px) {
            .cart-container {
                padding: 12px;
                margin: 5px;
            }

            .empty-cart {
                padding: 30px 10px;
            }

            .empty-cart h3 {
                font-size: 15px;
                margin-bottom: 6px;
            }

            .empty-cart p {
                font-size: 11px;
                margin-bottom: 12px;
            }

            .cart-item {
                gap: 8px;
                padding: 8px 0;
            }

            .cart-item img {
                width: 50px;
                height: 50px;
            }

            .cart-item h4 {
                font-size: 11px;
            }

            .qty button {
                width: 20px;
                height: 20px;
                font-size: 10px;
            }

            .qty span {
                min-width: 16px;
                font-size: 10px;
            }

            h2 {
                font-size: 18px;
            }

            .checkout-btn,
            .shopping {
                font-size: 12px;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <section class="cart-hero">
        <h2>Your Shopping Cart</h2>
    </section>
    <div class="cart-container">
        @php
            $cart = $cart ?? [];
        @endphp
    
        @if(count($cart) > 0)
            @foreach($cart as $productId => $item)
                <div class="cart-item" id="item-{{ $productId }}">
                    @if($item['image'])
                        <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
                    @else
                        <img src="https://placehold.co/100x100/cccccc/666666?text=Product" alt="{{ $item['name'] }}">
                    @endif
                    <h4>{{ $item['name'] }}</h4>
                    <div>₹{{ number_format((float)$item['price'], 2) }}</div>
                    <div class="qty">
                        <button type="button" onclick="changeQty({{ $productId }}, -1)">−</button>
                        <span id="qty-{{ $productId }}">{{ $item['quantity'] }}</span>
                        <button type="button" onclick="changeQty({{ $productId }}, 1)">+</button>
                    </div>
                    <div>₹<span id="sub-{{ $productId }}">{{ number_format((float)$item['price'] * $item['quantity'], 2) }}</span></div>
                    <button class="remove-btn" onclick="removeItem({{ $productId }})">✖</button>
                </div>
            @endforeach
    
            <div class="cart-total">
                Total: ₹<span id="total">{{ number_format(collect($cart)->sum(fn($item) => (float)$item['price'] * $item['quantity']), 2) }}</span>
            </div>
        <br>
            <a href="{{ route('checkout') }}" class="checkout-btn">Proceed to Checkout</a>
        @else
            <div class="empty-cart">
                <h3>Your cart is empty</h3>
                <p>Start shopping to add items to your cart</p>
                <a href="{{ route('shope') }}" class="shopping">Continue Shopping</a>
            </div>
        @endif
    </div>
    <br><br>
    
    <script>
        function changeQty(productId, val) {
            const qtyElement = document.getElementById('qty-' + productId);
            let currentQty = parseInt(qtyElement.innerText);
            currentQty += val;
    
            if (currentQty < 1) currentQty = 1;
    
            fetch('/cart/update', {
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
    
                    const price = parseFloat(data.cart[productId].price);
                    const subTotal = price * currentQty;
    
                    document.getElementById('sub-' + productId).innerText = subTotal.toFixed(2);
    
                    updateTotal(data.cart);
                }
            });
        }
    
        function removeItem(productId) {
            if (confirm('Remove this item from cart?')) {
                fetch('/cart/remove/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('item-' + productId).remove();
    
                    if (Object.keys(data.cart).length === 0) {
                        location.reload();
                    } else {
                        updateTotal(data.cart);
                    }
                });
            }
        }
    
        function updateTotal(cart) {
            let total = 0;
            for (let productId in cart) {
                total += cart[productId].price * cart[productId].quantity;
            }
            document.getElementById('total').innerText = total.toFixed(2);
        }
    </script>
</body>
</html>

@include('layout.footer')   