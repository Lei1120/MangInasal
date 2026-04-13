<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mang Inasal - Welcome</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            height: 100vh;
            background: linear-gradient(135deg, #2d7a3a 0%, #1a4d23 100%);
            position: relative;
            cursor: pointer;
        }

        /* Animated background */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .bg-animation .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 193, 7, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        .bg-animation .circle:nth-child(1) { width: 300px; height: 300px; top: -150px; left: -150px; }
        .bg-animation .circle:nth-child(2) { width: 500px; height: 500px; bottom: -250px; right: -250px; animation-delay: 5s; }
        .bg-animation .circle:nth-child(3) { width: 200px; height: 200px; top: 50%; left: 50%; transform: translate(-50%, -50%); animation-delay: 2s; }
        .bg-animation .circle:nth-child(4) { width: 150px; height: 150px; top: 20%; right: 10%; animation-delay: 8s; }
        .bg-animation .circle:nth-child(5) { width: 250px; height: 250px; bottom: 10%; left: 5%; animation-delay: 12s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-30px) rotate(10deg); }
        }

        /* Main content */
        .welcome-container {
            position: relative;
            z-index: 2;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            transition: all 0.3s ease;
        }

        .logo-icon {
            font-size: 180px;
            margin-bottom: 30px;
            text-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: #FFC107;
            animation: bounceIn 1s ease-out, pulse 2s infinite 1s;
        }

        @keyframes bounceIn {
            0% { opacity: 0; transform: scale(0.3); }
            50% { opacity: 1; transform: scale(1.05); }
            70% { transform: scale(0.9); }
            100% { transform: scale(1); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .tagline {
            font-size: 32px;
            margin-bottom: 40px;
            opacity: 0.95;
            color: #FFC107;
            animation: slideUp 0.8s ease-out 0.2s both;
            letter-spacing: 2px;
        }

        .touch-text {
            margin-top: 60px;
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        .touch-icon {
            font-size: 48px;
            margin-bottom: 15px;
            animation: bounce 1s infinite;
            color: #FFC107;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .touch-text p {
            font-size: 20px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 300;
        }

        /* Admin Login Button */
        .admin-login-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(10px);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            z-index: 10;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid rgba(255,193,7,0.5);
        }

        .admin-login-btn:hover {
            background: rgba(255,193,7,0.8);
            color: #1a4d23;
            transform: translateY(-2px);
        }

        /* Idle notice */
        .idle-notice {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: rgba(255, 193, 7, 0.7);
            z-index: 3;
            animation: idlePulse 3s infinite;
        }

        @keyframes idlePulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .logo-icon { font-size: 120px; }
            .tagline { font-size: 20px; }
            .touch-icon { font-size: 36px; }
            .touch-text p { font-size: 16px; }
            .admin-login-btn { bottom: 20px; right: 20px; padding: 8px 16px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
        <div class="circle"></div>
    </div>

    <div class="welcome-container" onclick="startOrdering()">
        <div class="logo-icon">
            <i class="fas fa-drumstick-bite"></i>
        </div>
        <div class="tagline">
            Ihaw-Sarap • Green Freshness
        </div>
        <div class="touch-text">
            <div class="touch-icon">
                <i class="fas fa-hand-pointer"></i>
            </div>
            <p>Touch to start ordering</p>
        </div>
    </div>

    <a href="/login" class="admin-login-btn" onclick="event.stopPropagation()">
        <i class="fas fa-user-shield"></i> Admin Login
    </a>

    <div class="idle-notice">
        Tap anywhere to begin your Mang Inasal experience
    </div>

    <script>
        let idleTimer;

        function startOrdering() {
            clearTimeout(idleTimer);
            window.location.href = "{{ route('login') }}";
        }

        function resetIdleTimer() {
            clearTimeout(idleTimer);
            idleTimer = setTimeout(() => {
                location.reload();
            }, 120000);
        }

        document.onmousemove = resetIdleTimer;
        document.onclick = resetIdleTimer;
        document.ontouchstart = resetIdleTimer;
        document.onkeypress = resetIdleTimer;

        resetIdleTimer();
    </script>
</body>
</html>