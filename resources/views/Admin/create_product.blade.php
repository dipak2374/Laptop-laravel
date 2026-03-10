@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --card-color: #0ea85a;
            --border-color: #ddd;
            --primary-color: #12c766;
            --text-white: #fff;
            --text-light: #555;
            --text-black: #000;
            --bg-yellow: #fff400;
            --primary-green-focus: #12c722;
            --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.1);
            --bg-light-gray: #f0f0f0;
            --bg-lighter-gray: #e0e0e0;
        }

        .content{
            padding: 40px;
        }

        .card{
            max-width: 720px;
            margin: 0 auto;
            color: var(--card-color);
        }

        .card h2{
            margin-bottom:18px;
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

        .box{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .box:focus{
            outline: none;
            border-color: var(--primary-green-focus);
            box-shadow: var(--shadow-card);
        }

        .form-grid textarea{
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .form-grid textarea:focus{
            outline: none;
            border-color: var(--primary-green-focus);
            box-shadow: var(--shadow-card);

        }

        .button-group{
            margin-top: 14px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .button-group button{
            background: var(--primary-color);
            color: var(--text-white);
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }

        .button-group button:hover{
            background: var(--bg-yellow);
            color: var(--text-black);
        }

        .button-group a{
            color: var(--text-black);
            text-decoration: none;
            /* border: 1px solid var(--border-color); */
            background: var(--bg-light-gray);
            padding: 8px 18px;
            border-radius: 8px;
            cursor: pointer;
        }

        .button-group a:hover{
            background: var(--bg-lighter-gray);
        }

    </style>
</head>
<body>
    <div class="main">
        <div class="content">
            <div class="card">
                <h2>Add New Product</h2>

                @if($errors->any())
                    <div style="color:red;margin-bottom:12px;">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('Admin.product.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <div class="form-grid">
                            <label>Product Name *</label>
                            <input class="box" type="text" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-grid">
                            <label>Description</label>
                            <textarea name="description" rows="4">{{ old('description') }}</textarea>
                        </div>
                        <div  class="form-grid">
                            <label>Price (₹) *</label>
                            <input class="box" type="number" name="price" value="{{ old('price') }}" step="0.01" min="0" required>
                        </div>
                        <div class="form-grid">
                            <label>Stock *</label>
                            <input class="box" type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px">Status</label>
                            <select name="status" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border-color);">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div>
                            <label style="display:block;font-weight:600;margin-bottom:6px">Product Image</label>
                            <input type="file" name="image" accept="image/*" style="width:100%; border:1px solid var(--border-color); padding:10px; border-radius:8px;">
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit"><i class="fas fa-save"></i> Create Product</button>
                        <a href="{{ route('Admin.adminproduct') }}"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')