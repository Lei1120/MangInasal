<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>Mang Inasal | Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
            height: 100vh;
            background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
            position: relative;
        }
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
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .welcome-container:active { transform: scale(0.98); }
        .logo-icon { 
            font-size: 120px; 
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
        h1 { 
            font-size: 64px; 
            font-weight: bold; 
            margin-bottom: 20px; 
            letter-spacing: 2px;
            background: linear-gradient(135deg, #FFC107, #FFA000); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
            background-clip: text;
            animation: slideUp 0.8s ease-out;
        }
        .tagline { 
            font-size: 28px; 
            margin-bottom: 40px; 
            opacity: 0.95;
            color: #FFC107;
            animation: slideUp 0.8s ease-out 0.2s both;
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
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .idle-notice {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 12px;
            color: rgba(255,193,7,0.7);
            z-index: 3;
            animation: idlePulse 3s infinite;
        }
        @keyframes idlePulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
        @media (max-width: 768px) {
            .logo-icon { font-size: 80px; }
            h1 { font-size: 40px; }
            .tagline { font-size: 20px; }
            .touch-icon { font-size: 36px; }
            .touch-text p { font-size: 16px; }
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
    <div class="logo-icon"><i class="fas fa-drumstick-bite"></i></div>
    <h1>mang inasal</h1>
    <div class="tagline">Ihaw-Sarap • Green Freshness</div>
    <div class="touch-text">
        <div class="touch-icon"><i class="fas fa-hand-pointer"></i></div>
        <p>Touch to start ordering</p>
    </div>
</div>
<div class="idle-notice">Tap anywhere to begin your Mang Inasal experience</div>

<script>
    function startOrdering() { 
        window.location.href = "{{ route('kiosk.index') }}"; 
    }
    
    let idleTimer;
    function resetIdleTimer() { 
        clearTimeout(idleTimer); 
        idleTimer = setTimeout(() => { 
            // Refresh current page to reset animation but stay on welcome
            if(window.location.pathname !== '/') {
                window.location.href = "{{ route('welcome') }}";
            }
        }, 120000); 
    }
    
    document.onmousemove = resetIdleTimer;
    document.onclick = resetIdleTimer;
    document.ontouchstart = resetIdleTimer;
    resetIdleTimer();
</script>
</body>
</html>