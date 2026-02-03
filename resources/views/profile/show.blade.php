<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Profile</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 40px 30px 20px;
            text-align: center;
            position: relative;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 5px solid rgba(255,255,255,0.3);
            margin: 0 auto 20px;
            background: rgba(12, 4, 4, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
        }

        .profile-title {
            font-size: 2.2em;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-subtitle {
            opacity: 0.9;
            font-size: 1.1em;
        }

        .edit-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .edit-toggle:hover {
            background: rgba(255,255,255,0.3);
            transform: translateY(-2px);
        }

        .content {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            font-size: 1em;
        }

        .form-group input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e1e5e9;
            border-radius: 12px;
            font-size: 1.1em;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4facfe;
            background: white;
            box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
        }

        .student-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item {
            text-align: center;
        }

        .info-label {
            font-size: 0.9em;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-value {
           font-size: 0.9em;
            font-weight: 700;
            color: #2c3e50;
        }

        .btn {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
            box-shadow: 0 10px 25px rgba(108, 117, 125, 0.4);
        }

        .content.view-mode .student-info {
            display: block;
        }
        .content.view-mode .form-group,
        .content.view-mode .btn,
        .content.view-mode .btn-secondary {
            display: none;
        }

        .content.edit-mode .student-info {
            display: none;
        }
        .content.edit-mode .form-group,
        .content.edit-mode .btn,
        .content.edit-mode .btn-secondary {
            display: block;
        }

        .error-messages {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .error-messages p {
            margin-bottom: 8px;
        }

        .error-messages p:last-child {
            margin-bottom: 0;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            color: #4facfe;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 0;
            transition: color 0.3s ease;
        }

        .back-link:hover {
            color: #3b82f6;
        }

        @media (max-width: 480px) {
            .container {
                margin: 10px;
                border-radius: 15px;
            }
            
            .profile-header {
                padding: 30px 20px 15px;
            }
            
            .content {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="profile-header">
            <button class="edit-toggle" onclick="toggleEditMode()"> Edit Profile</button>
            <div class="avatar"></div>
            <div class="profile-title">{{ $user->name }}</div>
            <div class="profile-subtitle">Information Technology Student</div>
        </div>

        <div class="content view-mode">
            @if ($errors->any())
                <div class="error-messages">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="student-info">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Student ID</div>
                        <div class="info-value">IT-2024-001</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Semester</div>
                        <div class="info-value">2026-1</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Projects</div>
                        <div class="info-value">12</div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" id="profileForm">
                @csrf
                <div class="form-group">
                    <label>Display Name</label>
                    <input type="text" name="name" value="{{ $user->name }}" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" value="{{ $user->email }}" required>
                </div>

                <button type="submit" class="btn">Save Changes</button>
                <button type="button" class="btn btn-secondary" onclick="toggleEditMode()" style="margin-top: 15px;">❌ Cancel</button>
            </form>

            <a href="{{ route('tasks.index') }}" class="back-link">
                ← Back to Tasks
            </a>
        </div>
    </div>

    <script>
        function toggleEditMode() {
            const content = document.querySelector('.content');
            content.classList.toggle('view-mode');
            content.classList.toggle('edit-mode');
            
            const button = document.querySelector('.edit-toggle');
            if (content.classList.contains('edit-mode')) {
                button.textContent = 'View Profile';
            } else {
                button.textContent = 'Edit Profile';
            }
        }

        // Auto-focus first input in edit mode
        document.addEventListener('DOMContentLoaded', function() {
            // Only focus if already in edit mode (after validation errors)
            if (document.querySelector('.edit-mode')) {
                const firstInput = document.querySelector('.edit-mode input');
                if (firstInput) firstInput.focus();
            }
        });
    </script>
</body>
</html>
