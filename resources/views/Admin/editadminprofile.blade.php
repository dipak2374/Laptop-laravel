@include('Admin.AdminLayout.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Admin Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --green-primary: #12c766;
            --green-dark: #0ea85a;
            --yellow-accent: #fff400;
            --text-black: #000;
            --text-dark: #333;
            --text-white: #fff;
            --bg-white: #ffffff;
            --bg-light: #f5f5f5;
            --border-light: #ddd;
            --error-bg: #fee;
            --error-border: #fcc;
            --error-text: #c33;
            --success-bg: #efe;
            --success-border: #cfc;
            --success-text: #3c3;
            --shadow-card: 0 10px 30px rgba(0,0,0,0.1);
        }

        .admin-header{
            color: var(--green-dark);
        }
        
        .edit-card {
            background: var(--bg-white);
            padding: 30px;
            border-radius: 16px;
            box-shadow: var(--shadow-card);
            max-width: 500px;
            margin: 0 auto;
        }

        .edit-card h2 {
            margin-bottom: 25px;
            color: var(--text-black);
            font-size: 22px;
        }

        .profile-image {
            text-align: center;
            margin-bottom: 25px;
        }

        .profile-image img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--text-black);
        }

        .profile-image input {
            display: none;
        }

        .upload-btn {
            margin-top: 12px;
            display: inline-block;
            font-size: 14px;
            color: var(--green-dark);
            cursor: pointer;
            text-decoration: underline;
            font-weight: 500;
        }

        .upload-btn:hover {
            color: var(--text-dark);
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            font-size: 14px;
            color: var(--green-dark);
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            outline: none;
            font-size: 14px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: var(--text-black);
            box-shadow: var(--shadow-card);
        }

        .alert {
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            color: var(--error-text);
        }

        .alert-success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        .alert p {
            margin: 5px 0;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: var(--green-primary);
            color: var(--text-white);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-save:hover {
            color: var(--text-black);
            background: var(--yellow-accent);
        }

        .btn-cancel {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-light);
            background: transparent;
            color: var(--text-black);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: 0.3s;
        }

        .btn-cancel:hover {
            background: var(--bg-light);
            border-color: var(--text-black);
        }

        .error-text {
            color: var(--error-text);
            font-size: 12px;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="main">
        <div class="admin-header">
            <h3>Edit Admin Profile</h3>
        </div>

        <div class="content">
            <div class="edit-card">

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="profile-image">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/logos/' . auth()->user()->avatar) }}" id="preview" alt="Profile">
                        @else
                            <img src="https://placehold.co/110x110/cccccc/666666?text=Profile" id="preview" alt="Profile">
                        @endif
                        <br>
                        <label class="upload-btn">
                            <i class="fas fa-camera"></i> Change Photo
                            <input type="file" name="avatar" accept="image/*" onchange="previewImage(event)">
                        </label>
                    </div>

                    <div class="input-group">
                        <label><i class="fas fa-user"></i> Full Name</label>
                        <input type="text" name="name" placeholder="Enter your name" value="{{ auth()->user()->name }}" required>
                        @error('name') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <div class="input-group">
                        <label><i class="fas fa-phone"></i> Phone Number</label>
                        <input type="text" name="phone" placeholder="Enter phone number" value="{{ auth()->user()->phone }}" required>
                        @error('phone') <div class="error-text">{{ $message }}</div> @enderror
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Save Changes</button>
                        <a href="{{ route('Admin.adminprofile') }}" class="btn-cancel"><i class="fas fa-times"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('preview').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>