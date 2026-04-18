<?php include_once('config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - Food Order System</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Outfit:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff4757;
            --primary-alt: #ff6b81;
            --admin-primary: #8b5cf6;
            --admin-alt: #c084fc;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.05);
            --glass-border: rgba(255, 255, 255, 0.1);
            --font-body: 'Outfit', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--font-body);
        }

        body {
            background-color: var(--dark);
            background-image: 
                radial-gradient(at 0% 0%, rgba(255, 71, 87, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.15) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            overflow: hidden;
            position: relative;
        }

        /* Animated Background Grid */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 50px 50px;
            z-index: -2;
            transform: perspective(500px) rotateX(60deg) translateY(-100px) translateZ(-200px);
            animation: gridMove 20s linear infinite;
            opacity: 0.5;
        }

        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0) translateZ(-200px); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(50px) translateZ(-200px); }
        }

        .portal-container {
            width: 100%;
            max-width: 900px;
            padding: 2rem;
            text-align: center;
            z-index: 1;
        }

        .header {
            margin-bottom: 3.5rem;
            animation: fadeInDown 1s ease-out;
        }

        .header h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #fff 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .header p {
            color: #94a3b8;
            font-size: 1.15rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
            margin-top: 2rem;
        }

        .portal-card {
            background: var(--glass);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 3.5rem 2rem;
            border-radius: 24px;
            text-decoration: none;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.3);
        }

        .portal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transform: translateX(-100%);
            transition: 0.6s;
        }

        .portal-card:hover::before {
            transform: translateX(100%);
        }

        .portal-card:hover {
            transform: translateY(-12px);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .user-card:hover {
            box-shadow: 0 25px 50px -12px rgba(255, 71, 87, 0.4);
        }
        
        .admin-card:hover {
            box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.4);
        }

        .icon-box {
            width: 85px;
            height: 85px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.8rem;
            font-size: 2.5rem;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .portal-card:hover .icon-box {
            transform: scale(1.15) rotate(5deg);
        }

        .user-card:hover .icon-box {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-alt) 100%);
            border-color: transparent;
            box-shadow: 0 10px 20px -5px rgba(255, 71, 87, 0.5);
        }

        .admin-card:hover .icon-box {
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-alt) 100%);
            border-color: transparent;
            box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.5);
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }

        .card-desc {
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.6;
        }

        .back-link {
            display: inline-block;
            margin-top: 4rem;
            color: #64748b;
            text-decoration: none;
            font-size: 0.95rem;
            transition: all 0.3s;
            padding: 10px 20px;
            border-radius: 12px;
        }

        .back-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .portal-card:nth-child(1) { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) 0.1s backwards; }
        .portal-card:nth-child(2) { animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) 0.2s backwards; }

        /* Responsive */
        @media (max-width: 768px) {
            .header h1 { font-size: 2.5rem; }
            .options-grid { grid-template-columns: 1fr; }
            .portal-card { padding: 2.5rem 1.5rem; }
        }
    </style>
</head>
<body>

    <div class="portal-container">
        <header class="header">
            <h1>Food Order System</h1>
            <p>Select your access portal</p>
        </header>

        <div class="options-grid">
            <!-- User Login Card -->
            <a href="login.php" class="portal-card user-card">
                <div class="icon-box">👤</div>
                <h2 class="card-title">User Login</h2>
                <p class="card-desc">Access your account to order delicious food, track orders, and manage your profile.</p>
            </a>

            <!-- Admin Login Card -->
            <a href="admin/login.php" class="portal-card admin-card">
                <div class="icon-box">🛡️</div>
                <h2 class="card-title">Admin Login</h2>
                <p class="card-desc">Management portal for administrators to manage menu, categories, and orders.</p>
            </a>
        </div>

        <a href="index.php" class="back-link">← Back to Homepage</a>
    </div>

</body>
</html>
