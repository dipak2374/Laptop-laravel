@include('layout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #12c766;
            --primary-hover: #fff400;
            --hero-bg: #c7c7c7;
            --page-bg: #f9fafb;
            --card-bg: #ffffff;
            --image-bg: #f3fafd;
            --text-white: #ffffff;
            --text-dark: #333333;
            --text-muted: #666666;
            --price-color: #000000;
            --border-light: #f0f0f0;
            --shadow-normal: 0 10px 30px rgba(0,0,0,0.08);
            --shadow-hover: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        body{
            background: var(--page-bg);
            color: var(--text-dark);
        }
        
        .product-hero{
            text-align:center;
            padding:70px 20px;
            background: var(--hero-bg);
            color: var(--text-white);
        }

        .product-hero h1{
            font-size: 36px;
            font-weight: 700;
            margin: 0;
        }
        
        .product-hero p{
            margin-top: 10px;
            font-size: 16px;
            color: var(--text-white);
            margin-bottom: 0;
        }
        
        
        .product-type{
            margin-top: 50px;
            text-align: center;
        }

        .product-section{
            max-width:1300px;
            margin:60px auto;
            padding:0 20px;
            display:grid;
            grid-template-columns:repeat(auto-fit,365px);
            justify-content:center;
            gap:50px;
        }
        
        .product-card{
            background: var(--card-bg);
            border-radius:18px;
            width:310px;
            min-height:380px;
            padding:20px;
            border:1px solid var(--border-light);
            box-shadow: var(--shadow-normal);
            transition:0.3s;
            text-align:center;
        }

        .product-card:hover{
            transform: translateY(-8px);
            box-shadow: var(--shadow-hover);
        }

        .product-img{
            width:100%;
            height:260px;
            border-radius:14px;
            overflow:hidden;
            background: var(--image-bg);
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .product-img img{
            width:100%;
            height:100%;
            object-fit:cover;
            transition:0.3s;
        }

        .product-card:hover .product-img img{
            transform: scale(1.06);
        }


        .product-card h3{
            font-size:18px;
            font-weight:600;
            color: var(--text-dark);
            margin-bottom:8px;
            margin-top: 15px;
        }

        .product-card p{
            font-size:14px;
            color: var(--text-muted);
            margin:10px 0 20px;
        }

        .stock-green{
            display: inline-block;
            padding: 4px 10px;
            background: #d4edda;
            color: #155724;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .stock-red{
            display: inline-block;
            padding: 4px 10px;
            background: #f8d7da;
            color: #721c24;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 15px;
        }
        
        .product-footer{
            display: flex;
            justify-content: space-between;
            align-items: center;
            width:100%;
        }
        
        .price{
            font-size:18px;
            font-weight:700;
            color: var(--price-color);
        }

        .product-footer a.button{
            padding:10px 20px;
            border-radius:20px;
            background: var(--primary);
            color: var(--text-white);
            text-decoration:none;
            font-weight:600;
            font-size:14px;
            transition:0.3s;
        }

        .product-footer a.button:hover{
            background: var(--primary-hover);
            color: var(--price-color);
        }

        @media(max-width:768px){
            .product-img{
                height: 220px;
            }
        }

        @media(max-width:768px){
            .product-hero{
                padding: 50px 15px;
            }

            .product-hero h1{
                font-size: 28px;
            }

            .product-hero p{
                font-size: 14px;
            }

            .product-section{
                grid-template-columns: repeat(auto-fit, 250px);
                gap: 35px;
                margin: 40px auto;
            }

            .product-card{
                width: 100%;
                min-height: 340px;
                padding: 15px;
            }

            .product-img{
                height: 200px;
            }

            .product-card h3{
                font-size: 16px;
                margin-bottom: 6px;
            }

            .product-card p{
                font-size: 13px;
                margin: 8px 0 15px;
            }

            .product-footer{
                flex-direction: column;
                gap: 10px;
            }

            .product-footer a.button{
                width: 100%;
                padding: 8px 15px;
                font-size: 13px;
            }

            .price{
                font-size: 16px;
            }
        }

        @media(max-width:576px){
            .product-hero{
                padding: 40px 15px;
            }

            .product-hero h1{
                font-size: 24px;
            }

            .product-hero p{
                font-size: 13px;
            }

            .product-type{
                margin-top: 30px;
            }

            .product-section{
                grid-template-columns: repeat(auto-fit, 1fr);
                gap: 25px;
                margin: 35px auto;
                max-width: 100%;
                padding: 0 15px;
            }

            .product-card{
                width: 100%;
                min-height: 320px;
                padding: 12px;
                border-radius: 12px;
            }

            .product-img{
                height: 180px;
                border-radius: 10px;
            }

            .product-card h3{
                font-size: 15px;
                margin-bottom: 5px;
            }

            .product-card p{
                font-size: 12px;
                margin: 6px 0 12px;
            }

            .product-footer a.button{
                padding: 7px 12px;
                font-size: 12px;
                border-radius: 16px;
            }

            .price{
                font-size: 15px;
            }
        }

        @media(max-width:400px){
            .product-hero{
                padding: 30px 10px;
            }

            .product-hero h1{
                font-size: 20px;
            }

            .product-hero p{
                font-size: 12px;
            }

            .product-section{
                grid-template-columns: 1fr;
                gap: 20px;
                margin: 25px auto;
                max-width: 100%;
                padding: 0 10px;
            }

            .product-card{
                width: 100%;
                min-height: 300px;
                padding: 10px;
                border-radius: 10px;
            }

            .product-img{
                height: 160px;
                border-radius: 8px;
            }

            .product-card h3{
                font-size: 14px;
                margin-bottom: 4px;
                margin-top: 8px;
            }

            .product-card p{
                font-size: 11px;
                margin: 5px 0 10px;
            }

            .product-footer{
                gap: 8px;
            }

            .product-footer a.button{
                padding: 6px 10px;
                font-size: 11px;
                width: 80px;
                border-radius: 14px;
            }

            .price{
                font-size: 14px;
            }
        }

        @media(max-width:320px){
            .product-hero{
                padding: 25px 8px;
            }

            .product-hero h1{
                font-size: 18px;
            }

            .product-hero p{
                font-size: 11px;
            }

            .product-section{
                margin: 20px auto;
                padding: 0 8px;
            }

            .product-card{
                min-height: 280px;
                padding: 8px;
            }

            .product-img{
                height: 140px;
            }

            .product-card h3{
                font-size: 13px;
            }

            .product-card p{
                font-size: 10px;
            }

            .button{
                padding: 5px 8px;
                font-size: 10px;
                width: 20px;
            }

            .price{
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <section class="product-hero">
        <h1>Our Products</h1>
        <p>Our best selling products</p>
    </section>

    @php
    // Filter only ACTIVE + IN STOCK products
    $activeProducts = $products->filter(function ($p) {
        $status = $p->status ?? 'active';     // in case status column exists
        $stock  = $p->stock ?? $p->quantity ?? 0; // supports stock or quantity
        return $status == 'active' && $stock > 0;
    });
    @endphp
    
    <section class="product-section">
        {{-- FIRST 3 PRODUCTS --}}
        @forelse($activeProducts->take(3) as $product)
        <div class="product-card">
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
                    <span class="stock-green">In Stock: {{ $product->stock }}</span>
                @else
                    <span class="stock-red">Out of Stock</span>
                @endif

            <div class="product-footer">
                <span class="price">₹{{ number_format($product->price, 2) }}</span>
                <a href="{{ route('viewproduct') }}?id={{ $product->id }}" class="button">View</a>
            </div>
        </div>
        @empty
            <div style="grid-column:1 / -1;text-align:center;padding:40px;color:#666;">
                No products available.
            </div>
        @endforelse
    </section>

    <section class="product-section">
        {{-- NEXT 3 PRODUCTS --}}
        @foreach($activeProducts->skip(3)->take(3) as $product)
        <div class="product-card">
            <div class="product-img">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                @else
                    <span>No Image</span>
                @endif
            </div>

            <h3>{{ $product->name }}</h3>
            <p>{{ $product->description ? Str::limit($product->description, 50) : 'No description available.' }}</p>

            <div class="product-footer">
                <span class="price">₹{{ number_format($product->price, 2) }}</span>
                <a href="{{ route('viewproduct') }}?id={{ $product->id }}" class="button">View</a>
            </div>
        </div>
        @endforeach
    </section>
</body>
</html>

@include('layout.footer')