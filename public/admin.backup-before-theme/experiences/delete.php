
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

// Find experience
$stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
$stmt->execute([$id]);

$experience = $stmt->fetch();

if (!$experience) {
    redirect('index.php');
}

$error = '';

// Delete experience only after POST confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission. Please try again.';

    } else {

        $stmt = $pdo->prepare(
            "DELETE FROM experiences WHERE id = ?"
        );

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

    <title>Delete Experience | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .delete-container {
            width: 100%;
            max-width: 520px;
            background: #111827;
            border: 1px solid #263449;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.3);
        }

        .warning-icon {
            width: 65px;
            height: 65px;
            background: rgba(239, 68, 68, 0.12);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 22px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 12px;
            color: #f9fafb;
        }

        .description {
            color: #94a3b8;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .experience-details {
            background: #0b1120;
            border: 1px solid #263449;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .experience-details h3 {
            color: #22d3ee;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .experience-details p {
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .experience-details p:last-child {
            margin-bottom: 0;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .warning-text {
            color: #fca5a5;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            flex: 1;
            min-width: 140px;
            padding: 13px 18px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.2s ease;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-delete:hover {
            background: #b91c1c;
        }

        .btn-cancel {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
        }

        .btn-cancel:hover {
            background: #334155;
            color: white;
        }

        @media (max-width: 480px) {
            .delete-container {
                padding: 25px 20px;
            }

            .actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <div class="delete-container">

        <div class="warning-icon">!</div>

        <h1>Delete Experience</h1>

        <p class="description">
            Are you sure you want to delete this work experience?
            Please review the information before continuing.
        </p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="experience-details">

            <h3><?= e($experience['position']) ?></h3>

            <p>
                <strong>Company:</strong>
                <?= e($experience['company']) ?>
            </p>

            <p>
                <strong>Start Date:</strong>
                <?= e($experience['start_date']) ?>
            </p>

            <p>
                <strong>End Date:</strong>
                <?= !empty($experience['end_date'])
                    ? e($experience['end_date'])
                    : 'Present' ?>
            </p>

        </div>

        <p class="warning-text">
            Warning: This action cannot be undone.
        </p>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="actions">

                <button type="submit" class="btn btn-delete">
                    Yes, Delete Experience
                </button>

                <a href="index.php" class="btn btn-cancel">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>
</html>
