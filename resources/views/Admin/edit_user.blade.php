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
            --alert-danger: #ff0000;
            --button-bg: #12c766;
            --button-text: #ffffff;
            --link-text: #555555;
            --primary-green-focus: #12c722;
            --shadow-card: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .content{
            padding:40px;
        }
    
        .card{
            max-width:720px;
            margin:0 auto;
            color: var(--primary-text);
        }
    
        .card h2{
            margin-bottom:18px;
        }
    
        .alert-danger{
            color:red;
            margin-bottom:12px;
        }
    
        .form-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
        }
    
        .form-group{
            margin-bottom:12px;
        }
    
        .form-group label{
            display:block;
            font-weight:600;
            margin-bottom:6px;
        }
    
        .form-group input {
            width:100%;
            padding:10px;
            border-radius:8px;
            border:1px solid var(--input-border);
        }

        .form-group input:focus{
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
            background: var(--button-bg);
            color: var(--button-text);
            padding: 10px 18px;
            border-radius: 8px;
            border: none;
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
                <h2>Edit User</h2>
                
                @if($errors->any())
                    <div class="alert-danger">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
    
                <form method="POST" action="{{ route('Admin.user.update', $user) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                        <div class="form-group">
                            <label >Role</label>
                            <select name="role" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;">
                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" style="width:100%;padding:10px;border-radius:8px;border:1px solid #ddd;">
                                <option value="active" {{ old('status', ($user->status ?? 'active')) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $user->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>New Password (leave blank to keep)</label>
                            <input type="password" name="password">
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation">
                        </div>
                        <div class="form-group" >
                            <label>Avatar</label>
                            <input type="file" name="avatar" accept="image/*" style="width:100%;">
                            @if($user->avatar)
                                <div style="margin-top:8px;"><img src="{{ asset('storage/' . $user->avatar) }}" style="width:64px;height:64px;border-radius:8px;object-fit:cover;"></div>
                            @endif
                        </div>
                    </div>
    
                    <div class="button-group">
                        <button type="submit">Save</button>
                        <a href="{{ route('Admin.user') }}">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

@include('Admin.AdminLayout.footer')