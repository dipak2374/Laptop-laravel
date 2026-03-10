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
            --text-primary: #0ea85a;
            --success-bg: #e6ffed;
            --success-border: #c7f0d1;
            --success-text: #0a7a3a;
            --input-border: #ddd;
            --input-focus-shadow: rgba(18,199,102,0.3);
            --button-text: #fff;
            --link-text: #000;
            --bg-yellow: #fff400;
            --bg-light-gray: #f0f0f0;
            --bg-lighter-gray: #e0e0e0;
        }

        .content{
            padding:40px;
        }
    
        .card{
            max-width:720px;
            margin:0 auto; 
            color: var(--text-primary);
        }
    
        .card h2{
            margin-bottom:18px;
        }
    
        .alert-success{
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 12px;
            color: var(--success-text);
        }
    
        .form-group label{
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
    
        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }
    
        .form-grid input{
            width:100%;
            padding:10px;
            border-radius:8px;
            border:1px solid var(--input-border);
        }
    
        .form-grid input:focus{
            outline:none;
            border-color:#12c766;
            box-shadow:0 0 6px var(--input-focus-shadow);
        }
    
        .create-user-actions{
            margin-top:14px;
            display:flex;
            gap:10px;
            align-items:center;
        }
    
        .create-user-actions button{
            background: var(--primary);
            color: var(--button-text);
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
        }

        .create-user-actions button:hover{
            background: var(--bg-yellow);
            color: var(--link-text);
        }

        .create-user-actions a{
            background: var(--bg-light-gray);
            color: var(--link-text);
            text-decoration: none;
            padding: 7px 18px;
            border-radius: 8px;
            cursor: pointer;
        }
    
        .create-user-actions a:hover {
            background: var(--bg-lighter-gray);
        }
        
    </style>
</head>
<body>    
    <div class="main">
        <div class="content">
            <div class="card">
                <h2>Create User</h2>
    
                @if(session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif
    
                @if($errors->any())
                    <div style="color:red;margin-bottom:12px;">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
    
                <form method="POST" action="{{ route('Admin.user.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" >
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;">
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" required>
                        </div>
                        <div class="form-group">
                            <label>Avatar</label>
                            <input type="file" name="avatar" accept="image/*" style="width:100%;">
                        </div>
                    </div>
    
                    <div class="create-user-actions">
                        <button type="submit"><i class="fas fa-save"></i> Create</button>
                        <a href="{{ route('Admin.user') }}"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')