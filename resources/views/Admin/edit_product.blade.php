@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --primary-text: #0ea85a;
            --input-border: #dddddd;
            --info-text: #666666;
            --button-bg: #12c766;
            --button-text: #ffffff;
            --link-text: #555555;
            --primary-green-focus: #12c722;
            --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .content{
            padding: 40px;
        }

        .card{
            max-width: 720px;
            margin: 0 auto;
            color: var(--primary-text);
        }

        .card h2{
            margin-bottom: 18px;
        }

        .form-group{
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px; 
        }

        .form-grid{
            grid-column:1/-1;
        }

        .form-grid label{
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .form-grid input{
            width: 100%;
            padding:10px;
            border-radius:8px;
            border: 1px solid var(--input-border);
        }

        .form-grid input:focus{
            outline: none;
            border-color: var(--primary-green-focus);
            box-shadow: var(--shadow-card);
        }

        .form-grid textarea{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--input-border);
        }

        .form-grid textarea:focus{
            outline: none;
            border-color: var(--primary-green-focus);
            box-shadow: var(--shadow-card);
        }

        .form-grid select{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--input-border);
        }

        .image{
            margin-top:8px;
        }

        .image img{
            width: 100px;
            height: 100px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--input-border);
        }

        .image p{
            font-size: 12px;
            color: var(--info-text);
            margin-top: 4px;
        }

        .button-group{
            margin-top: 14px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .button-group button{
            background: var(--button-bg);
            color: var(--button-text);
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .button-group a{
            color: var(--link-text);
            text-decoration: none;
        }

    </style>
</head>
<body>
    <div class="main">
        <div class="content">
            <div class="card">
                <h2>Edit Product</h2>
    
                @if($errors->any())
                    <div style="color:red;margin-bottom:12px;">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
    
                <form method="POST" action="{{ route('Admin.product.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <div class="form-grid">
                            <label>Product Name *</label>
                            <input type="text" name="name" value="{{ old('name', $product->name) }}" required >
                        </div>
                        <div class="form-grid">
                            <label>Description</label>
                            <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                        </div>
                        <div class="form-grid">
                            <label>Price (₹) *</label>
                            <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="form-grid">
                            <label>Stock *</label>
                            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required >
                        </div>
                        <div class="form-grid">
                            <label>Status</label>
                            <select name="status">
                                <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="form-grid">
                            <label>Product Image</label>
                            <input type="file" name="image" accept="image/*" style="width:100%;">
                            @if($product->image)
                                <div class="image">
                                    <img src="{{ asset('storage/' . $product->image) }}" >
                                    <p>Current image</p>
                                </div>
                            @endif
                        </div>
                    </div>
    
                    <div class="button-group">
                        <button type="submit">Update Product</button>
                        <a href="{{ route('Admin.adminproduct') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')