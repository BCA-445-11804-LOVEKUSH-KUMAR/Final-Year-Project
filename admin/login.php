<?php include_once('../config/constants.php'); ?>

<?php 
    $login_err = "";

    // Check whether the Submit Button is Clicked or Not
    if(isset($_POST['submit']))
    {
        // Process for Login
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = $_POST['password'];

        // SQL to check whether the user with username exists
        $sql = "SELECT * FROM tbl_admin WHERE username=?";
        if($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $res = mysqli_stmt_get_result($stmt);

            if($row = mysqli_fetch_assoc($res))
            {
                $db_password = $row['password'];
                $id = $row['id'];
                $login_success = false;

                // Check if password matches (Bcrypt or MD5 fallback)
                if(password_verify($password, $db_password))
                {
                    $login_success = true;
                }
                else if(md5($password) === $db_password)
                {
                    $login_success = true;
                    // Auto-upgrade to Bcrypt
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $update_sql = "UPDATE tbl_admin SET password=? WHERE id=?";
                    $update_stmt = mysqli_prepare($conn, $update_sql);
                    mysqli_stmt_bind_param($update_stmt, "si", $new_hash, $id);
                    mysqli_stmt_execute($update_stmt);
                }

                if($login_success)
                {
                    $_SESSION['login'] = "<div class='success'>Login Successful.</div>";
                    $_SESSION['user'] = $username; 
                    header('location:'.SITEURL.'admin/');
                    exit;
                }
                else
                {
                    $login_err = "Invalid username or password.";
                }
            }
            else
            {
                $login_err = "Invalid username or password.";
            }
            mysqli_stmt_close($stmt);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Food Order System</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8b5cf6; /* Switch to modern purple for admin */
            --primary-alt: #c084fc;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.05);
            --font-heading: 'Outfit', sans-serif;
            --font-body: 'Outfit', sans-serif;
        }

        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: var(--font-body);
        }

        body {
            background-color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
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
        }

        body::after {
            content: '';
            position: absolute;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 60%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: -1;
            filter: blur(60px);
        }

        @keyframes gridMove {
            0% { transform: perspective(500px) rotateX(60deg) translateY(0) translateZ(-200px); }
            100% { transform: perspective(500px) rotateX(60deg) translateY(50px) translateZ(-200px); }
        }

        .login-card {
            background: var(--glass);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid var(--glass-border);
            width: 100%;
            max-width: 480px;
            padding: 50px 45px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), inset 0 0 0 1px rgba(255,255,255,0.05);
            animation: fadeIn 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        /* Tech-style corner accents */
        .login-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            border-radius: 24px;
            box-shadow: 
                inset 2px 2px 0 0 rgba(139, 92, 246, 0.3),
                inset -2px -2px 0 0 rgba(139, 92, 246, 0.1);
            pointer-events: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .login-header {
            text-align: center;
            margin-bottom: 45px;
        }

        .login-header h2 {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 700;
            font-family: var(--font-heading);
            margin-bottom: 12px;
            background: linear-gradient(135deg, #fff 0%, var(--primary-alt) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: #94a3b8;
            font-size: 1.05rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #cbd5e1;
            margin-bottom: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-control {
            width: 100%;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 16px 20px;
            border-radius: 12px;
            color: #fff;
            font-size: 1.05rem;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: #475569;
        }

        .form-control:focus {
            outline: none;
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            transform: translateX(4px);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-left: 4px solid #ef4444;
            color: #ef4444;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .alert-danger::before {
            content: '❌';
            font-size: 1.1rem;
        }

        .btn-primary {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-alt) 100%);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 20px -5px rgba(139, 92, 246, 0.4);
            margin-top: 15px;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(rgba(255,255,255,0.2), transparent);
            border-radius: 12px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-primary:hover::before {
            opacity: 1;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -5px rgba(139, 92, 246, 0.5);
            letter-spacing: 2px;
        }

        .btn-primary:active {
            transform: translateY(1px);
        }

        .portal-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 25px;
            color: #64748b;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s;
            padding: 12px;
            border-radius: 12px;
            font-weight: 500;
        }

        .portal-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
        }

        .shield-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            display: inline-block;
            filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.4));
            animation: float-icon 4s ease-in-out infinite;
        }
        
        @keyframes float-icon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <span class="shield-icon">🛡️</span>
            <h2>Admin Login</h2>
            <p>Authorized personnel only</p>
        </div>

        <?php 
            if(!empty($login_err)) {
                echo '<div class="alert alert-danger">' . $login_err . '</div>';
            }
            
            if(isset($_SESSION['no-login-message'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['no-login-message'] . '</div>';
                unset($_SESSION['no-login-message']);
            }
        ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter administrative username" required>
            </div>    
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter security passphrase" required>
            </div>
            <div class="form-group">
                <input type="submit" name="submit" class="btn-primary" value="Access Dashboard">
            </div>
            <a href="../portal.php" class="portal-link">← Switch Portal</a>
        </form>
    </div>

</body>
</html>