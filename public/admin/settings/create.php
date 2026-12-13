
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$key = '';
$value = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $key = trim($_POST['setting_key'] ?? '');
        $value = trim($_POST['setting_value'] ?? '');

        if ($key === '') {

            $error = 'Setting key is required.';

        } else {

            $stmt = $pdo->prepare(
                "SELECT id FROM settings WHERE setting_key = ?"
            );

            $stmt->execute([$key]);

            if ($stmt->fetch()) {

                $error = 'This setting key already exists.';

            } else {

                $stmt = $pdo->prepare(
                    "INSERT INTO settings (setting_key, setting_value)
                     VALUES (?, ?)"
                );

                $stmt->execute([$key, $value]);

                redirect('index.php');
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Setting | DevPortfolio</title>

    <link rel="stylesheet" href="/assets/css/admin.css?v=4">

    <style>
        .create-content {
            max-width: 1100px;
            margin: auto;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #a3a3a3;
            font-size: 14px;
        }

        .form-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 14px;
            overflow: hidden;
        }

        .form-card-heading {
            padding: 23px;
            border-bottom: 1px solid #3a3a3a;
        }

        .form-card-heading h2 {
            font-size: 18px;
            margin-bottom: 7px;
        }

        .form-card-heading p {
            color: #a3a3a3;
            font-size: 13px;
        }

        .setting-form {
            padding: 25px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 13px;
            font-weight: 600;
            color: #eeeeee;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px 15px;
            background: #191919;
            border: 1px solid #3a3a3a;
            border-radius: 9px;
            color: #fff;
            font-family: inherit;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #fff;
            box-shadow: 0 0 0 3px rgba(255,255,255,.07);
        }

        .form-help {
            display: block;
            color: #888;
            font-size: 12px;
            margin-top: 8px;
        }

        .error-message {
            background: #3b2424;
            border: 1px solid #633838;
            color: #ffaaaa;
            padding: 14px 17px;
            border-radius: 9px;
            margin: 20px 25px 0;
            font-size: 13px;
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 1px solid #3a3a3a;
        }

        .save-btn {
            display: inline-block;
            padding: 12px 20px;
            background: #fff;
            color: #171717;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }

        .save-btn:hover {
            background: #d4d4d4;
        }

        .cancel-btn {
            display: inline-block;
            padding: 12px 20px;
            background: #383838;
            color: #fff;
            border: 1px solid #505050;
            border-radius: 8px;
            font-size: 13px;
            text-decoration: none;
        }

        .cancel-btn:hover {
            background: #505050;
        }

        @media (max-width: 750px) {
            .page-heading h1 {
                font-size: 23px;
            }

            .setting-form {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>DevPortfolio.</h2>
            <p>Administration Panel</p>
        </div>

        <p class="nav-label">Main Menu</p>

        <nav>
            <a href="../dashboard.php">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="../profile.php">
                <span class="nav-icon">◉</span>
                Manage Profile
            </a>

            <a href="../projects/index.php">
                <span class="nav-icon">▣</span>
                Manage Projects
            </a>

            <a href="../skills/index.php">
                <span class="nav-icon">✦</span>
                Manage Skills
            </a>

            <a href="../education/index.php">
                <span class="nav-icon">▤</span>
                Education
            </a>

            <a href="../experiences/index.php">
                <span class="nav-icon">◷</span>
                Experiences
            </a>

            <a href="../certificates/index.php">
                <span class="nav-icon">♧</span>
                Certificates
            </a>

            <a href="../messages/index.php">
                <span class="nav-icon">✉</span>
                Messages
            </a>

            <a href="index.php" class="active">
                <span class="nav-icon">⚙</span>
                Settings
            </a>
        </nav>

        <a href="../logout.php" class="logout">
            <span class="nav-icon">↪</span>
            Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="create-content">

            <div class="page-heading">
                <h1>Add New Setting</h1>
                <p>Create a new configuration for your portfolio website.</p>
            </div>

            <section class="form-card">

                <div class="form-card-heading">
                    <h2>Setting Information</h2>
                    <p>Enter the setting key and its corresponding value.</p>
                </div>

                <?php if ($error): ?>
                    <div class="error-message">
                        <?= e($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="setting-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(csrfToken()) ?>"
                    >

                    <div class="form-group">

                        <label for="setting_key">Setting Key</label>

                        <input
                            type="text"
                            id="setting_key"
                            name="setting_key"
                            placeholder="Example: site_name"
                            value="<?= e($key) ?>"
                            required
                        >

                        <small class="form-help">
                            Use a unique name to identify this setting.
                        </small>

                    </div>

                    <div class="form-group">

                        <label for="setting_value">Setting Value</label>

                        <textarea
                            id="setting_value"
                            name="setting_value"
                            placeholder="Enter setting value"
                        ><?= e($value) ?></textarea>

                        <small class="form-help">
                            Enter the value associated with this setting.
                        </small>

                    </div>

                    <div class="form-actions">

                        <button type="submit" class="save-btn">
                            Save Setting
                        </button>

                        <a href="index.php" class="cancel-btn">
                            Cancel
                        </a>

                    </div>

                </form>

            </section>

        </div>

    </main>

</div>

</body>
</html>
