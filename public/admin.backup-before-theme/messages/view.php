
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

// Retrieve message
$stmt = $pdo->prepare(
    "SELECT * FROM messages WHERE id = ?"
);

$stmt->execute([$id]);

$message = $stmt->fetch();

if (!$message) {
    redirect('index.php');
}

// Mark message as read
if (empty($message['is_read'])) {

    $stmt = $pdo->prepare(
        "UPDATE messages SET is_read = 1 WHERE id = ?"
    );

    $stmt->execute([$id]);

    $message['is_read'] = 1;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>View Message | DevPortfolio Admin</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 28px;
            margin-bottom: 7px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .back-btn {
            background: #1e293b;
            color: #e5e7eb;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            border: 1px solid #334155;
            transition: 0.3s;
        }

        .back-btn:hover {
            border-color: #06b6d4;
            background: #334155;
        }

        .message-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            padding: 25px;
            border-bottom: 1px solid #263449;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .card-header h2 {
            font-size: 20px;
        }

        .read-badge {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .details {
            padding: 25px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .detail-item {
            background: #172235;
            padding: 17px;
            border-radius: 9px;
            border: 1px solid #263449;
            min-width: 0;
        }

        .detail-item .label {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 9px;
            text-transform: uppercase;
        }

        .detail-item .value {
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .content-section {
            padding: 25px;
            border-top: 1px solid #263449;
        }

        .content-section h3 {
            font-size: 18px;
            margin-bottom: 17px;
        }

        .message-content {
            background: #172235;
            border: 1px solid #263449;
            border-radius: 10px;
            padding: 22px;
            color: #cbd5e1;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            min-height: 150px;
        }

        .actions {
            padding: 22px 25px;
            border-top: 1px solid #263449;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .reply-btn {
            background: #06b6d4;
            color: #0b1120;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            transition: 0.3s;
        }

        .reply-btn:hover {
            background: #22d3ee;
            transform: translateY(-2px);
        }

        .messages-btn {
            background: #1e293b;
            color: #e5e7eb;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            border: 1px solid #334155;
            font-size: 14px;
            transition: 0.3s;
        }

        .messages-btn:hover {
            border-color: #06b6d4;
        }

        @media (max-width: 600px) {

            body {
                padding: 20px 12px;
            }

            .header h1 {
                font-size: 23px;
            }

            .details {
                grid-template-columns: 1fr;
                padding: 17px;
                gap: 12px;
            }

            .content-section {
                padding: 17px;
            }

            .card-header {
                padding: 18px;
            }

            .actions {
                padding: 17px;
            }

        }

    </style>

    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <!-- Header -->
    <div class="header">

        <div>
            <h1>Message Details</h1>
            <p>Read and respond to messages from your portfolio visitors.</p>
        </div>

        <a href="index.php" class="back-btn">
            ← Back to Messages
        </a>

    </div>

    <!-- Message Card -->
    <div class="message-card">

        <div class="card-header">

            <h2>Contact Message #<?= e($message['id']) ?></h2>

            <span class="read-badge">
                ✓ Read
            </span>

        </div>

        <!-- Sender Information -->
        <div class="details">

            <div class="detail-item">
                <span class="label">Sender Name</span>
                <span class="value">
                    <?= e($message['name']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Email Address</span>
                <span class="value">
                    <?= e($message['email']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Subject</span>
                <span class="value">
                    <?= e($message['subject']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="label">Date Received</span>
                <span class="value">
                    <?= e(formatDate($message['created_at'])) ?>
                </span>
            </div>

        </div>

        <!-- Message Content -->
        <div class="content-section">

            <h3>Message Content</h3>

            <div class="message-content"><?= e($message['message']) ?></div>

        </div>

        <!-- Actions -->
        <div class="actions">

            <a
                href="mailto:<?= e($message['email']) ?>?subject=<?= rawurlencode('Re: ' . $message['subject']) ?>"
                class="reply-btn"
            >
                ✉ Reply by Email
            </a>

            <a href="index.php" class="messages-btn">
                Back to Messages
            </a>

        </div>

    </div>

</div>

</body>
</html>
