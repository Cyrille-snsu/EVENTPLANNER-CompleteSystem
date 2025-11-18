<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anyssa's Events</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            width: 100%;
            box-sizing: border-box;
        }
        body {
            height: 100vh;
            width: 100vw;
            overflow: hidden;
        }
        .landing-bg {
            background: url('{{ asset('images/landing-logo.jpg') }}') no-repeat center center;
            background-size: contain;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            opacity: 10;
        }
        .center-content {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }
        .btn-get-started {
            background: #fff;
            border-radius: 16px;
            padding: 20px 48px;
            font-size: 1.5rem;
            font-weight: bold;
            color: #222;
            text-decoration: none;
            box-shadow: 0 2px 16px rgba(0,0,0,0.08);
            border: none;
            letter-spacing: 1px;
            transition: box-shadow 0.18s, transform 0.12s;
        }
        .btn-get-started:hover {
            box-shadow: 0 4px 24px rgba(0,0,0,0.16);
            transform: translateY(-2px) scale(1.03);
        }
    </style>
</head>
<body>
    <div class="landing-bg"></div>
    <div class="center-content">
        <a href="{{ route('register') }}" class="btn-get-started">GET STARTED</a>
    </div>
</body>
</html>