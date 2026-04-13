<!DOCTYPE html>
<html>
<head>
    <title>Register - Mang Inasal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2d7a3a 0%, #1a4d23 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #2d7a3a 0%, #1a4d23 100%);
            color: white;
            text-align: center;
            padding: 30px;
        }
        .header i { font-size: 60px; margin-bottom: 10px; }
        .header h1 { font-size: 28px; }
        .form-container { padding: 30px; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
        }
        .btn-register {
            width: 100%;
            padding: 14px;
            background: #2d7a3a;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-register:hover { background: #1a4d23; }
        .login-link { text-align: center; margin-top: 20px; }
        .login-link a { color: #2d7a3a; text-decoration: none; font-weight: bold; }
        .error { background: #fee; color: #c33; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        .info { background: #e3f2fd; color: #1976d2; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="header">
            <i class="fas fa-user-plus"></i>
            <h1>Create Account</h1>
            <p>Register as a Kiosk User</p>
        </div>
        
        <div class="form-container">
            <div class="info">
                <i class="fas fa-info-circle"></i> After registration, you can login and start ordering!
            </div>
            
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            
            <form method="POST" action="/register">
                @csrf
                <div class="input-group">
                    <label><i class="fas fa-user"></i> Full Name</label>
                    <input type="text" name="name" placeholder="Enter your full name" required>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Enter password (minimum 6 characters)" required>
                </div>
                
                <div class="input-group">
                    <label><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" name="password_confirmation" placeholder="Confirm your password" required>
                </div>
                
                <button type="submit" class="btn-register">Create Account</button>
            </form>
            
            <div class="login-link">
                <a href="/login">Already have an account? Login here</a>
            </div>
        </div>
    </div>
</body>
</html>