@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        :root{
            --primary: #12c766;
            --secondary: #0ea85a;
            --danger: #dc3545;
            --danger-hover: #c82333;
            --light: #f0f0f0;
            --dark: #333;
            --text-black: #000000;
            --background: #f9f9f9;
            --box-shadow: rgba(0, 0, 0, 0.1);
            --border: #dddddd;
            --border-color-focus: #12c722;
            --bg-white: #ffffff;
            --bg-hover: #fff400;
            --bg-dark: #e0e0e0;
            --info-text-bg: #e7f3ff;
            --info-border: #2196F3;
            --info-text-color: #0c5460;
        }


        .admin-header{
            color: var(--secondary);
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
            box-shadow: 0 10px 30px var(--box-shadow);
        }
    
        .card-header {
            margin-bottom: 30px;
            color: var(--secondary);
        }
    
        .card-header h3 {
            margin: 0;
            font-size: 24px;
        }
    
        .form-group {
            margin-bottom: 20px;
        }
    
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--secondary);
        }
    
        input[type="text"],
        input[type="number"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
    
        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="date"]:focus,
        select:focus {
            outline: none;
            border-color: var(--border-color-focus);
            box-shadow: 0 0 0 3px var(--box-shadow);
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
            color: var(--danger);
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
            background: var(--primary);
            color: var(--bg-white);
        }
    
        .btn-primary:hover {
            color: var(--text-black);
            background: var(--bg-hover);
        }
    
        .btn-secondary {
            background: var(--light);
            color: var(--dark);
            text-decoration: none;
        }
    
        .btn-secondary:hover {
            background: var(--bg-dark);
        }
    
        .btn-danger {
            background: var(--danger);
            color: var(--bg-white);
        }
    
        .btn-danger:hover {
            background: var(--danger-hover);
        }
    
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    
        .alert-danger {
            background: var(--alert-danger-bg);
            border: 1px solid var(--alert-danger-border);
            color: var(--alert-danger-color);
        }
    
        .info-text {
            background: var(--info-text-bg);
            border-left: 4px solid var(--info-border);
            padding: 12px 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--info-text-color);
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Edit Coupon</h3>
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
                <div class="info-text">
    
                    <i class="fas fa-info-circle"></i> Coupon Code: <strong>{{ $coupon->code }}</strong> | Times Used: <strong>{{ $coupon->used }}</strong>
                </div>
                <form action="{{ route('admin.coupons.update', $coupon->id) }}" method="POST">
    
                    @csrf
    
                    @method('PUT')                <div class="form-group">
    
                        <label for="code">Coupon Code <span style="color: #dc3545;">*</span></label>
                        <input type="text" id="code" name="code" placeholder="e.g., SAVE20" value="{{ old('code', $coupon->code) }}" required>
                        @error('code')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-row">
    
                        <div class="form-group">
                            <label for="type">Discount Type <span style="color: #dc3545;">*</span></label>
                            <select id="type" name="type" required onchange="updateValueLabel()">
                                <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>Percentage (%)</option>
                                <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (₹)</option>
                            </select>
                            @error('type')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
    
                            <label for="value"><span id="valueLabel">Discount Value</span> <span style="color: #dc3545;">*</span></label>
                            <input type="number" id="value" name="value" placeholder="0" step="0.01" min="0" value="{{ old('value', $coupon->value) }}" required>
                            @error('value')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-row">
    
                        <div class="form-group">
                            <label for="usage_limit">Usage Limit (Leave empty for unlimited)</label>
                            <input type="number" id="usage_limit" name="usage_limit" placeholder="e.g., 100" min="1" value="{{ old('usage_limit', $coupon->usage_limit) }}">
                            @error('usage_limit')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
    
                            <label for="expires_at">Expiry Date (Leave empty for no expiry)</label>
                            <input type="date" id="expires_at" name="expires_at" value="{{ old('expires_at', $coupon->expires_at ? $coupon->expires_at->format('Y-m-d') : '') }}">
                            @error('expires_at')
                                <div class="error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
    
                        <div class="checkbox-group">
                            <input type="checkbox" id="active" name="active" value="1" {{ old('active', $coupon->active) ? 'checked' : '' }}>
                            <label for="active" style="margin: 0;">Active</label>
                        </div>
                        <small style="color: #0ea85a;">Check this box to make the coupon available</small>
    
                    </div>                <div class="form-actions">
    
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Coupon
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
        // Initialize label on page load
    
        updateValueLabel();
    </script>    
</body>
</html>

@include('Admin.AdminLayout.footer')
