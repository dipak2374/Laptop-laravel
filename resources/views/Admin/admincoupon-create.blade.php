@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root {
            --primary-green: #12c766;
            --primary-green-dark: #0ea85a;
            --primary-green-focus: #12c722;

            --accent-yellow: #fff400;

            --text-black: #000000;
            --text-dark: #333333;
            --text-gray: #666666;
            --text-white: #ffffff;

            --bg-white: #ffffff;
            --bg-light-gray: #f0f0f0;
            --bg-lighter-gray: #e0e0e0;

            --border-light: #dddddd;

            --danger-red: #dc3545;
            --danger-bg: #f8d7da;
            --danger-border: #f5c6cb;
            --danger-text: #721c24;

            --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .admin-header{
            color: var(--primary-green-dark);
        }
    
        .content {
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }
    
        .card {
            background: var(--bg-white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
        }
    
        .card-header {
            margin-bottom: 30px;
        }
    
        .card-header h3 {
            margin: 0;
            font-size: 24px;
            color: var(--primary-green-dark);
        }
    
        .form-group {
            margin-bottom: 20px;
        }
    
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-green-dark);
        }
    
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-light);
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
    
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: var(--primary-green-focus);
            box-shadow: var(--shadow-card);
        }
    
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
    
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
    
        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin: 0;
        }
    
        .error-text {
            color: var(--danger-red);
            font-size: 13px;
            margin-top: 5px;
        }
    
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
    
        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    
        .btn-primary {
            background: var(--primary-green);
            color: var(--text-white);
        }
    
        .btn-primary:hover {
            color: var(--text-black);
            background: var(--accent-yellow);
        }
    
        .btn-secondary {
            background: var(--bg-light-gray);
            color: var(--text-black);
            text-decoration: none;
        }
    
        .btn-secondary:hover {
            background: var(--bg-lighter-gray);
        }
    
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    
        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }
    
        .alert-error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .form-group span{
            color: var(--danger-red);
        }

        .formm-group small{
            color: var(--primary-green-dark);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Create New Coupon</h3>
        </div>

        <div class="content">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3>Coupon Details</h3>
                </div>

                <form action="{{ route('admin.coupons.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="code">Coupon Code <span>*</span></label>
                        <input type="text" id="code" name="code" placeholder="e.g., SAVE20" value="{{ old('code') }}" required>
                        @error('code')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="type">Discount Type <span>*</span></label>
                            <select id="type" name="type" required onchange="updateValueLabel()">
                                <option value="percent" {{ old('type') === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount (₹)</option>
                            </select>
                            @error('type')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="value">Discount Value<span>*</span></label>
                            <input type="number" id="value" name="value" placeholder="0" step="0.01" min="0" value="{{ old('value') }}" required>
                            @error('value')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="usage_limit">Usage Limit (Leave empty for unlimited)</label>
                            <input type="number" id="usage_limit" name="usage_limit" placeholder="e.g., 100" min="1" value="{{ old('usage_limit') }}">
                            @error('usage_limit')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="expires_at">Expiry Date (Leave empty for no expiry)</label>
                            <input type="date" id="expires_at" name="expires_at" value="{{ old('expires_at') }}">
                            @error('expires_at')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="active" name="active" value="1" {{ old('active') ? 'checked' : '' }}>
                            <label for="active" style="margin: 0;">Active</label>
                        </div>
                        <small>Check this box to make the coupon available immediately</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Coupon
                        </button>
                        <a href="{{ route('admin.coupons') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function updateValueLabel() {
            const type = document.getElementById('type').value;
            const label = document.getElementById('valueLabel');
            if (type === 'percent') {
                label.textContent = 'Discount % Value';
            } else {
                label.textContent = 'Discount ₹ Amount';
            }
        }
    </script>
</body>
</html>

@include('Admin.AdminLayout.footer')