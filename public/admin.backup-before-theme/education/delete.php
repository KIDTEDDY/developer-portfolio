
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

// Find education record
$stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
$stmt->execute([$id]);

$education = $stmt->fetch();

if (!$education) {
    redirect('index.php');
}

$error = '';

// Delete education record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission. Please try again.';

    } else {

        $stmt = $pdo->prepare(
            "DELETE FROM education WHERE id = ?"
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

    <title>Delete Education | DevPortfolio</title>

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

        .container {
            width: 100%;
            max-width: 500px;
        }

        .delete-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 15px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .warning-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 22px;
            border-radius: 50%;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
            font-size: 35px;
            font-weight: bold;
        }

        h1 {
            font-size: 25px;
            color: #f8fafc;
            margin-bottom: 12px;
        }

        .description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .education-info {
            background: #0b1120;
            border: 1px solid #334155;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 25px;
            text-align: left;
        }

        .education-info h3 {
            color: #22d3ee;
            font-size: 17px;
            margin-bottom: 9px;
        }

        .education-info p {
            color: #cbd5e1;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .record-id {
            color: #64748b !important;
            font-size: 12px !important;
            margin-top: 12px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 13px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .button-group {
            display: flex;
            gap: 12px;
        }

        .btn {
            flex: 1;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 13px 15px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-danger:hover {
            background: #ef4444;
        }

        .btn-secondary {
            background: #1e293b;
            border: 1px solid #334155;
            color: #cbd5e1;
        }

        .btn-secondary:hover {
            background: #334155;
        }

        .warning-note {
            color: #64748b;
            font-size: 12px;
            margin-top: 22px;
        }

        @media (max-width: 480px) {
            .delete-card {
                padding: 25px 18px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <div class="delete-card">

        <div class="warning-icon">!</div>

        <h1>Delete Education?</h1>

        <p class="description">
            Are you sure you want to delete this education record?
            This action cannot be undone.
        </p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <div class="education-info">

            <h3>
                <?= e($education['institution']) ?>
            </h3>

            <p>
                <?= e($education['qualification']) ?>
            </p>

            <p>
                <?= e($education['field_of_study']) ?>
            </p>

            <p class="record-id">
                Education Record #<?= e($education['id']) ?>
            </p>

        </div>

        <form method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="button-group">

                <button type="submit" class="btn btn-danger">
                    Yes, Delete
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

        <p class="warning-note">
            Deleting this record permanently removes it from your database.
        </p>

    </div>

</div>

</body>
</html>
