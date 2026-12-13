
<?php

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/middleware/auth.php';

guestOnly();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    require_once __DIR__ . '/../app/models/Admin.php';

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission. Please try again.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $adminModel = new Admin();
        $admin = $adminModel->authenticate($username, $password);

        if ($admin) {
            session_regenerate_id(true);

            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            redirect(APP_URL . '/admin/dashboard.php');
        } else {
            $error = 'Incorrect username or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | DevPortfolio</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at top left, #12334b, transparent 45%),
                #07111f;
            color: #eaf2ff;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            padding: 42px 35px;
            background: #101e30;
            border: 1px solid rgba(0, 220, 255, 0.18);
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .login-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(0, 217, 255, 0.12);
            color: #00d9ff;
            font-size: 30px;
        }

        .login-container h1 {
            text-align: center;
            font-size: 27px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #9aabc0;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 600;
            color: #dce8f5;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #293b50;
            border-radius: 9px;
            background: #091626;
            color: #fff;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #00d9ff;
            box-shadow: 0 0 0 3px rgba(0, 217, 255, 0.12);
        }

        .login-button {
            width: 100%;
            padding: 14px;
            margin-top: 8px;
            border: none;
            border-radius: 9px;
            background: #00c9ed;
            color: #07111f;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            background: #00e5ff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 217, 255, 0.2);
        }

        .error-message {
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 80, 80, 0.3);
            border-radius: 8px;
            background: rgba(255, 60, 60, 0.1);
            color: #ff8585;
            font-size: 14px;
        }

        .back-link {
            display: block;
            margin-top: 25px;
            text-align: center;
            color: #00d9ff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #fff;
        }

        .login-footer {
            margin-top: 30px;
            text-align: center;
            color: #71849a;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 32px 23px;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-icon">🔐</div>

        <h1>Welcome Back</h1>

        <p class="subtitle">
            Sign in to access your administration panel
        </p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Sign In →
            </button>

        </form>

        <a href="../index.php" class="back-link">
            ← Back to Portfolio
        </a>

        <div class="login-footer">
            © <?= date('Y') ?> DevPortfolio. All rights reserved.
        </div>

    </div>

</body>
</html>
