@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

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
            --primary-hover: #fff400;
            --hero-bg: #c7c7c7;
            --bg-page: #ffffff;
            --bg-card: #ffffff;
            --bg-soft: #f3fdfa;
            --bg-image: #f3fafd;
            --text-dark: #333333;
            --text-black: #000000;
            --text-muted: #666666;
            --text-white: #ffffff;
            --stock-green-bg: #e6f7ea;
            --stock-green-text: #1e7e34;
            --stock-red-bg: #fdecea;
            --stock-red-text: #b71c1c;
            --border-light: #dddddd;
            --border-soft: #f0f0f0;
            --shadow-soft: 0 10px 30px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
            --shadow-box: rgba(18,199,102,0.3);
        }
        
        .shop-hero {
            background: var(--hero-bg);
            padding: 80px 20px;
            text-align: center;
            color: var(--text-white);
        }

        .shop-hero h1 {
            font-size: 42px;
            margin: 0;
        }

        .shop-hero p {
            margin-top: 10px;
            font-size: 16px;
            margin-bottom: 0;
        }
        
        .serch-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .serch-container input {
            flex: 1;
            width: 400px;
            padding: 12px 15px;
            border-radius: 25px;
            border: 1px solid var(--text-dark);
            font-size: 14px;
            color: var(--text-dark);
            min-width: 200px;
        }

        .serch-container input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 8px var(--shadow-box);
        }
        
        .shop-wrapper {
            max-width: 1300px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            justify-items: center;
        }

        @media (max-width: 1024px) {
            .shop-wrapper { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 768px) {
            .shop-wrapper { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .shop-wrapper { grid-template-columns: 1fr; }
        }
        
        .product {
            background: var(--bg-card);
            border-radius: 18px;
            width: 100%;
            max-width: 390px;
            min-height: 380px;
            padding: 20px;
            box-shadow: var(--shadow-soft);
            transition: 0.3s;
            text-align: center;
            border: 1px solid var(--border-soft);
        }

        .product:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }
        
        .product-img {
            width: 100%;
            height: 260px;
            border-radius: 14px;
            overflow: hidden;
            background: var(--bg-image);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.3s;
        }

        .product:hover .product-img img {
            transform: scale(1.06);
        }
        
        .product h3 {
            font-size: 18px;
            color: var(--text-dark);
            font-weight: 600;
            margin: 10px 0;
        }

        .product p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }
        
        .stock {
            font-size: 12px;
            padding: 6px 12px;
            border-radius: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 12px;
        }

        .stock-green {
            background: var(--stock-green-bg);
            color: var(--stock-green-text);
        }

        .stock-red {
            background: var(--stock-red-bg);
            color: var(--stock-red-text);
        }
        
        .footer-sec {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-top: 12px;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-black);
        }
        
        .view-btn {
            padding: 10px 20px;
            border-radius: 20px;
            background: var(--primary);
            color: var(--text-white);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
        }

        .view-btn:hover {
            background: var(--primary-hover);
            color: var(--text-black);
        }

        .filter-section{
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
        }
        
        /* .filter-box {
            max-width: 300px;
            margin: auto;
            text-align: center;
        }*/

        .filter-box form {
            margin-top: 65px;
            /* border: 1px solid var(--border-light); */
            border-radius: 8px;
            /* width: 300px; */
            padding: 30px;
            background: var(--bg-card);
        } 

        .filter-box h2 {
            margin-bottom: 10px;
            font-size: 25px;
            color: var(--text-dark);
        }

        .section{
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: baseline;
            gap: 10px;
            margin-bottom: 15px;
        }

        .section input {
            display: block;
            margin-bottom: 8px;
            cursor: pointer;
        }

        .apply-btn {
            margin-top: 12px;
            padding: 8px 14px;
            background: var(--primary-dark);
            color: var(--text-white);
            width: 50%;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .apply-btn:hover {
            background: var(--primary-hover);
            color: var(--text-black);
        }

        .price-row input {
            width: 100%;
            padding: 8px;
        }

        /* Comprehensive Responsive Design */
        @media (max-width: 1024px) {
            .shop-hero {
                padding: 60px 15px;
            }

            .shop-hero h1 {
                font-size: 36px;
            }

            .shop-hero p {
                font-size: 15px;
            }

            .serch-container input {
                max-width: 350px;
            }

            .shop-wrapper {
                gap: 15px;
                margin: 45px auto;
            }

            .product {
                max-width: 320px;
            }

            .product-img {
                height: 240px;
            }

            .product h3 {
                font-size: 16px;
            }

            .product p {
                font-size: 13px;
            }

            .footer-sec {
                flex-wrap: wrap;
            }

            .view-btn {
                padding: 8px 16px;
                font-size: 13px;
            }

            .filter-box form {
                width: 280px;
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .shop-hero {
                padding: 50px 15px;
            }

            .shop-hero h1 {
                font-size: 28px;
            }

            .shop-hero p {
                font-size: 14px;
            }

            .serch-container {
                flex-direction: column;
                padding: 0 15px;
            }

            .serch-container input {
                max-width: 100%;
                min-width: unset;
            }

            .serch-container button {
                width: 100%;
            }

            .shop-container {
                display: grid;
                grid-template-columns: 1fr;
                padding: 0 15px;
            }

            .filter-box {
                margin-bottom: 30px;
            }

            .filter-box form {
                width: 100%;
                max-width: 300px;
                margin: 20px auto;
                padding: 20px;
            }

            .filter-box h2 {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .apply-btn {
                width: 60%;
                padding: 10px 15px;
            }

            .shop-wrapper {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
                margin: 35px auto;
                padding: 0 10px;
            }

            .product {
                max-width: 100%;
                width: 100%;
                min-height: 350px;
                padding: 15px;
            }

            .product-img {
                height: 200px;
            }

            .product h3 {
                font-size: 15px;
                margin: 8px 0;
            }

            .product p {
                font-size: 12px;
                margin-bottom: 8px;
            }

            .stock {
                font-size: 11px;
                padding: 5px 10px;
                margin-bottom: 10px;
            }

            .footer-sec {
                flex-direction: column;
                align-items: stretch;
                gap: 8px;
            }

            .price {
                font-size: 16px;
            }

            .view-btn {
                width: 100%;
                padding: 8px 12px;
                font-size: 12px;
                text-align: center;
            }
        }

        @media (max-width: 600px) {
            .shop-hero {
                padding: 40px 12px;
            }

            .shop-hero h1 {
                font-size: 24px;
            }

            .shop-hero p {
                font-size: 13px;
            }

            .serch-container {
                gap: 8px;
                padding: 0 10px;
            }

            .serch-container input {
                padding: 10px 12px;
                font-size: 13px;
            }

            .serch-container button {
                padding: 10px 15px;
                font-size: 13px;
            }

            .shop-wrapper {
                grid-template-columns: 1fr;
                gap: 12px;
                margin: 30px auto;
                padding: 0 12px;
            }

            .product {
                min-height: 320px;
            }

            .product-img {
                height: 180px;
            }

            .product h3 {
                font-size: 14px;
            }

            .product p {
                font-size: 11px;
            }

            .filter-box form {
                padding: 18px;
                margin-top: 30px;
            }

            .filter-box h2 {
                font-size: 18px;
            }

            .price-row input {
                font-size: 12px;
                padding: 6px;
            }

            .apply-btn {
                width: 70%;
                padding: 7px 12px;
                font-size: 12px;
            }

            .stock {
                font-size: 10px;
                padding: 4px 8px;
            }

            .price {
                font-size: 15px;
            }

            .view-btn {
                padding: 7px 10px;
                font-size: 11px;
                border-radius: 16px;
            }
        }

        @media (max-width: 400px) {
            .shop-hero {
                padding: 30px 10px;
            }

            .shop-hero h1 {
                font-size: 20px;
            }

            .shop-hero p {
                font-size: 12px;
            }

            .serch-container {
                gap: 5px;
                padding: 0 8px;
            }

            .serch-container input {
                padding: 8px 10px;
                font-size: 12px;
                border-radius: 20px;
            }

            .serch-container button {
                padding: 8px 12px;
                font-size: 12px;
                border-radius: 20px;
            }

            .shop-wrapper {
                gap: 10px;
                margin: 25px auto;
                padding: 0 8px;
            }

            .product {
                min-height: 300px;
                padding: 10px;
                border-radius: 14px;
            }

            .product-img {
                height: 160px;
                border-radius: 10px;
            }

            .product h3 {
                font-size: 13px;
                margin: 6px 0;
            }

            .product p {
                font-size: 10px;
                margin-bottom: 6px;
            }

            .filter-box {
                margin-top: 20px;
            }

            .filter-box form {
                width: 100%;
                max-width: none;
                padding: 15px;
                margin-top: 20px;
                border-radius: 6px;
            }

            .filter-box h2 {
                font-size: 16px;
                margin-bottom: 12px;
            }

            .section {
                margin-bottom: 12px;
            }

            .section input {
                margin-bottom: 6px;
            }

            .price-row {
                margin-bottom: 8px;
            }

            .price-row input {
                font-size: 11px;
                padding: 5px;
            }

            .apply-btn {
                width: 80%;
                padding: 6px 10px;
                font-size: 11px;
            }

            .stock {
                font-size: 9px;
                padding: 3px 6px;
                margin-bottom: 8px;
            }

            .footer-sec {
                gap: 5px;
            }

            .price {
                font-size: 14px;
            }

            .view-btn {
                padding: 6px 8px;
                font-size: 10px;
            }
        }

        @media (max-width: 320px) {
            .shop-hero {
                padding: 25px 8px;
            }

            .shop-hero h1 {
                font-size: 18px;
            }

            .shop-hero p {
                font-size: 11px;
            }

            .serch-container {
                gap: 3px;
                padding: 0 5px;
            }

            .serch-container input,
            .serch-container button {
                padding: 6px 8px;
                font-size: 11px;
            }

            .shop-wrapper {
                margin: 20px auto;
                padding: 0 5px;
                gap: 8px;
            }

            .product {
                min-height: 280px;
                padding: 8px;
                border-radius: 12px;
            }

            .product-img {
                height: 140px;
            }

            .product h3 {
                font-size: 12px;
                margin: 4px 0;
            }

            .product p {
                font-size: 9px;
                margin-bottom: 4px;
            }

            .filter-box form {
                padding: 12px;
            }

            .filter-box h2 {
                font-size: 14px;
            }

            .price-row input {
                font-size: 10px;
            }

            .apply-btn {
                width: 90%;
                padding: 5px 8px;
                font-size: 10px;
            }

            .stock {
                font-size: 8px;
                padding: 2px 4px;
            }

            .price {
                font-size: 13px;
            }

            .view-btn {
                padding: 5px 6px;
                font-size: 9px;
                border-radius: 14px;
            }
        }
    </style>
</head>
<body>
    <!-- HERO -->
    <section class="shop-hero">
        <h1>Our Shop</h1>
        <p>Discover quality products at the best price</p>

        <!-- SEARCH FORM -->
        <!-- <form method="GET" action="{{ route('shope') }}" style="margin-top:20px;max-width:500px;margin-left:auto;margin-right:auto;">
            <div class="serch-container">
                <input type="text" name="search" placeholder="Search products by name or description..." value="{{ $search }}">
                <button type="submit" style="padding:12px 25px;border-radius:25px;background:#12c766;color:#fff;border:none;font-weight:600;cursor:pointer;transition:0.3s;">
                    <i class="fas fa-search"></i> Search</button>
            </div>
        </form> -->
    </section>

    <div class="shop-container">
        <div class="filter-section">
            <form method="GET" action="{{ route('shope') }}" style="margin-top:20px;max-width:500px;margin-left:auto;margin-right:auto;">
                <div class="serch-container">
                    <input type="text" name="search" placeholder="Search products by name or description..." value="{{ $search }}">
                    <button type="submit" style="padding:12px 25px;border-radius:25px;background:#12c766;color:#fff;border:none;font-weight:600;cursor:pointer;transition:0.3s;">
                        <i class="fas fa-search"></i> Search</button>
                </div>
            </form>
            <section class="filter-box" >
                <form method="GET" action="{{ route('shope.index') }}">
                    <div class="section">

                        <div class="price-row">
                            <input type="number"
                                   name="min_price"
                                   placeholder="Min"
                                   value="{{ request('min_price') }}"
                                   min="0">
                        </div>
                        <div class="price-row">
                            <input type="number"
                                   name="max_price"
                                   placeholder="Max"
                                   value="{{ request('max_price') }}"
                                   min="0">
                                </div>
                        <button class="apply-btn" type="submit">Apply</button>
                    </div>
                </form>
            </section>
        </div>

        <section class="shop-wrapper">
            @forelse($products as $product)
            <div class="product">
                <div class="product-img">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <span>No Image</span>
                    @endif
                </div>
                <h3>{{ $product->name }}</h3>

                <p>{{ $product->description ? Str::limit($product->description, 50) : 'No description available.' }}</p>

                {{-- STOCK DISPLAY --}}
                @if($product->stock > 0)
                    <span class="stock stock-green">In Stock: {{ $product->stock }}</span>
                @else
                    <span class="stock stock-red">Out of Stock</span>
                @endif

                <div class="footer-sec">
                    <span class="price">₹{{ number_format($product->price, 2) }}</span>

                    <a href="{{ route('viewproduct') }}?id={{ $product->id }}" class="view-btn">
                        View
                    </a>
                </div>

            </div>

            @empty
            <div style="grid-column:1 / -1;text-align:center;padding:40px;color:#666;">
                No products available at the moment.
            </div>
            @endforelse
        </section>
    </div>
</body>
</html>

@include('layout.footer')