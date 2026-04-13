<!DOCTYPE html>
<html>
<head>
    <title>Mang Inasal Login</title>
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
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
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
        .btn-login {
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
        .btn-login:hover { background: #1a4d23; }
        .register-link { text-align: center; margin-top: 20px; }
        .register-link a { color: #2d7a3a; text-decoration: none; font-weight: bold; }
        .demo-accounts { background: #f5f5f5; padding: 15px; border-radius: 10px; margin-top: 20px; font-size: 12px; }
        .demo-accounts strong { color: #2d7a3a; }
        .error { background: #fee; color: #c33; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
        .success { background: #efe; color: #3a7a3a; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="header">
            <i class="fas fa-drumstick-bite"></i>
            <h1>Mang Inasal</h1>
            <p>Kiosk Ordering System</p>
        </div>
        
        <div class="form-container">
            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif
            
            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif
            
            <form method="POST" action="/login">
                @csrf
                <div class="input-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn-login">Login</button>
            </form>
            
            <div class="register-link">
                <a href="/register">📝 Don't have an account? Register here</a>
            </div>
            
            <div class="demo-accounts">
                <p><strong>Demo Accounts:</strong></p>
                <p><i class="fas fa-crown"></i> Admin: admin@admin.com / admin123</p>
                <p><i class="fas fa-user"></i> Kiosk: kiosk@kiosk.com / kiosk123</p>
            </div>
        </div>
    </div>
</body>
</html>