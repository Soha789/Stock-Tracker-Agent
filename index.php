<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stock Tracker App</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .greeting-page {
            text-align: center;
            color: white;
            padding: 40px;
            max-width: 600px;
        }

        .greeting-page h1 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .greeting-page p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.9;
        }

        .get-started-btn {
            background-color: white;
            color: #667eea;
            border: none;
            padding: 15px 40px;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .get-started-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .app-page {
            display: none;
            width: 100%;
            height: 100vh;
        }

        .app-page iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        .app-page.active {
            display: block;
        }

        .greeting-page.hidden {
            display: none;
        }
    </style>
</head>
<body>
    <!-- Greeting Page -->
    <div class="greeting-page" id="greetingPage">
        <h1>Welcome to Stock Tracker! 📈</h1>
        <p>Track your favorite stocks in real-time and stay updated with the latest market trends.</p>
        <button class="get-started-btn" onclick="showApp()">Get Started</button>
    </div>

    <!-- App Page with Embedded Link -->
    <div class="app-page" id="appPage">
        <iframe src="https://v0-stock-tracker-agent-two.vercel.app" allowfullscreen></iframe>
    </div>

    <script>
        function showApp() {
            document.getElementById('greetingPage').classList.add('hidden');
            document.getElementById('appPage').classList.add('active');
        }
    </script>
</body>
</html>
