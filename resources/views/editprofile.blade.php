<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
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
            --primary: #12c722;
            --primary-hover: #fff400;
            --secondary: #0ea85a;
            --bg-hero: #c7c7c7;
            --bg-page: #ffffff;
            --bg-form: #ffffff;
            --bg-footer: #f9f9f9;
            --text-dark: #333333;
            --text-muted: #666666;
            --text-light: #777777;
            --text-white: #ffffff;
            --border-light: #dddddd;
            --border-soft: #e5e5e5;
            --shadow-form: 0 12px 30px rgba(0,0,0,0.08);
        }

        body {
            min-height: 100vh;
            background: var(--bg-page);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .edit-card {
            background: var(--bg-form);
            width: 400px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 20px 45px rgba(0,0,0,0.15);
        }

        .edit-card h2 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--secondary);
        }

        .profile-image {
            text-align: center;
            margin-bottom: 20px;
        }

        .profile-image img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
        }

        .profile-image input {
            display: none;
        }

        .upload-btn {
            margin-top: 10px;
            display: inline-block;
            font-size: 13px;
            color: var(--secondary);
            cursor: pointer;
            text-decoration: underline;
        }

        .input-group {
            margin-bottom: 16px;
        }

        .input-group label {
            font-size: 13px;
            color: var(--secondary);
            display: block;
            margin-bottom: 5px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid var(--border-light);
            outline: none;
            font-size: 14px;
        }

        .input-group input:focus {
            border-color: var(--primary);
        }

        .btn-save {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            border: none;
            background: var(--primary);
            color: var(--text-white);
            font-size: 15px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-save:hover {
            color: #000;
            background: var(--primary-hover);
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .edit-card {
                width: 90%;
                max-width: 380px;
                padding: 28px;
                border-radius: 16px;
            }

            .edit-card h2 {
                font-size: 22px;
                margin-bottom: 20px;
            }

            .profile-image img {
                width: 90px;
                height: 90px;
            }

            .input-group label {
                font-size: 12px;
            }

            .input-group input {
                padding: 10px;
                font-size: 13px;
            }

            .btn-save {
                padding: 11px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
                min-height: auto;
            }

            .edit-card {
                width: 100%;
                padding: 24px;
                border-radius: 14px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            }

            .edit-card h2 {
                font-size: 20px;
                margin-bottom: 18px;
            }

            .profile-image {
                margin-bottom: 18px;
            }

            .profile-image img {
                width: 80px;
                height: 80px;
                border-width: 2px;
            }

            .upload-btn {
                margin-top: 8px;
                font-size: 12px;
            }

            .input-group {
                margin-bottom: 14px;
            }

            .input-group label {
                font-size: 11px;
                margin-bottom: 4px;
            }

            .input-group input {
                padding: 10px;
                border-radius: 20px;
                font-size: 13px;
            }

            .btn-save {
                padding: 10px;
                font-size: 13px;
                margin-top: 8px;
                border-radius: 25px;
            }
        }

        @media (max-width: 360px) {
            .edit-card {
                padding: 20px;
                border-radius: 12px;
            }

            .edit-card h2 {
                font-size: 18px;
            }

            .profile-image img {
                width: 70px;
                height: 70px;
            }

            .input-group input {
                padding: 9px;
                font-size: 12px;
            }

            .btn-save {
                padding: 9px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    @auth
    <div class="edit-card">
        <h2>Edit Profile</h2>

        @if($errors->any())
            <div style="background: #fee; border: 1px solid #fcc; border-radius: 5px; padding: 10px; margin-bottom: 15px; color: #c33; font-size: 13px;">
                @foreach($errors->all() as $error)
                    <p style="margin: 5px 0;">• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('success'))
            <div style="background: #efe; border: 1px solid #cfc; border-radius: 5px; padding: 10px; margin-bottom: 15px; color: #3c3; font-size: 13px;">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="profile-image">
                @if(auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" id="preview" alt="Profile">
                @else
                    <img src="https://placehold.co/110x110/cccccc/666666?text=Profile" id="preview" alt="Profile">
                @endif
                <br>
                <label class="upload-btn">
                    Change Photo
                    <input type="file" name="avatar" accept="image/*" onchange="previewImage(event)">
                </label>
            </div>

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" value="{{ auth()->user()->name }}" required>
                @error('name') <small style="color: red;">{{ $message }}</small> @enderror
           </div>

            <div class="input-group">
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter phone number" value="{{ auth()->user()->phone }}" required>
                @error('phone') <small style="color: red;">{{ $message }}</small> @enderror
            </div>
    
            <button type="submit" class="btn-save">Save Changes</button>
        </form>
    </div>
    @endauth

    @guest
    <div class="edit-card" style="text-align:center;">
        <h2>Access Denied</h2>
        <p>Please <a href="{{ route('login') }}">login</a> to edit your profile.</p>
    </div>
    @endguest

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
