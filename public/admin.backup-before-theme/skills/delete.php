
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php');
}

$stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
$stmt->execute([$id]);

$skill = $stmt->fetch();

if (!$skill) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission. Please try again.';

    } else {

        $stmt = $pdo->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$id]);

        redirect('index.php');
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Skill | DevPortfolio</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .delete-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 15px;
            padding: 35px;
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        .warning-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 22px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border-radius: 50%;
            font-size: 30px;
        }

        h1 {
            color: #f8fafc;
            font-size: 25px;
            margin-bottom: 12px;
        }

        .description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .skill-name {
            display: inline-block;
            color: #67e8f9;
            background: rgba(6, 182, 212, 0.1);
            padding: 9px 15px;
            border-radius: 8px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .warning-message {
            color: #fca5a5;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 12px;
        }

        .delete-btn,
        .cancel-btn {
            flex: 1;
            padding: 13px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .cancel-btn {
            background: #263449;
            color: #cbd5e1;
        }

        .cancel-btn:hover {
            background: #334155;
            color: white;
        }

        @media (max-width: 450px) {
            .delete-card {
                padding: 25px 18px;
            }

            .actions {
                flex-direction: column;
            }
        }

    </style>

    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <div class="delete-card">

        <div class="warning-icon">!</div>

        <h1>Delete Skill?</h1>

        <p class="description">
            Are you sure you want to permanently delete this skill
            from your portfolio?
        </p>

        <div class="skill-name">
            <?= e($skill['name']) ?>
        </div>

        <p class="warning-message">
            This action cannot be undone.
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

            <div class="actions">

                <button type="submit" class="delete-btn">
                    Yes, Delete Skill
                </button>

                <a href="index.php" class="cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>
</html>
