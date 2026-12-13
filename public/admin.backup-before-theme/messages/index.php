
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Retrieve all messages
$stmt = $pdo->query(
    "SELECT * FROM messages ORDER BY id DESC"
);

$messages = $stmt->fetchAll();

// Calculate message statistics
$totalMessages = count($messages);
$unreadMessages = 0;

foreach ($messages as $message) {
    if (empty($message['is_read'])) {
        $unreadMessages++;
    }
}

$readMessages = $totalMessages - $unreadMessages;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Messages | DevPortfolio Admin</title>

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
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            margin-bottom: 8px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .back-btn {
            background: #1e293b;
            color: #e5e7eb;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 8px;
            border: 1px solid #334155;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #334155;
            border-color: #06b6d4;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-card p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 28px;
        }

        .total h2 {
            color: #22d3ee;
        }

        .unread h2 {
            color: #fbbf24;
        }

        .read h2 {
            color: #34d399;
        }

        .messages-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-header {
            padding: 22px;
            border-bottom: 1px solid #263449;
        }

        .card-header h2 {
            font-size: 19px;
            margin-bottom: 6px;
        }

        .card-header p {
            color: #94a3b8;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #172235;
            color: #94a3b8;
            text-align: left;
            padding: 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 17px 16px;
            border-bottom: 1px solid #263449;
            font-size: 14px;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #172235;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .message-name {
            font-weight: bold;
            color: #f1f5f9;
        }

        .email {
            color: #94a3b8;
        }

        .subject {
            color: #cbd5e1;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-unread {
            background: rgba(245, 158, 11, 0.12);
            color: #fbbf24;
        }

        .status-read {
            background: rgba(16, 185, 129, 0.12);
            color: #34d399;
        }

        .view-btn {
            display: inline-block;
            background: rgba(6, 182, 212, 0.12);
            color: #22d3ee;
            padding: 8px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .view-btn:hover {
            background: #06b6d4;
            color: #0b1120;
        }

        .empty-state {
            text-align: center;
            padding: 65px 20px;
        }

        .empty-state .icon {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 9px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
        }

        .footer {
            padding: 18px 22px;
            color: #64748b;
            font-size: 12px;
            border-top: 1px solid #263449;
        }

        @media (max-width: 700px) {
            body {
                padding: 22px 12px;
            }

            .header h1 {
                font-size: 24px;
            }

            .stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .stat-card {
                padding: 17px;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <!-- Page Header -->
    <div class="header">

        <div>
            <h1>Contact Messages</h1>
            <p>Manage messages sent by visitors to your portfolio.</p>
        </div>

        <a href="../dashboard.php" class="back-btn">
            ← Back to Dashboard
        </a>

    </div>

    <!-- Statistics -->
    <div class="stats">

        <div class="stat-card total">
            <p>Total Messages</p>
            <h2><?= $totalMessages ?></h2>
        </div>

        <div class="stat-card unread">
            <p>Unread Messages</p>
            <h2><?= $unreadMessages ?></h2>
        </div>

        <div class="stat-card read">
            <p>Read Messages</p>
            <h2><?= $readMessages ?></h2>
        </div>

    </div>

    <!-- Messages Table -->
    <div class="messages-card">

        <div class="card-header">
            <h2>All Messages</h2>
            <p>View and manage messages received from portfolio visitors.</p>
        </div>

        <?php if (empty($messages)): ?>

            <div class="empty-state">
                <div class="icon">📭</div>
                <h3>No Messages Yet</h3>
                <p>Messages submitted through your contact form will appear here.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($messages as $message): ?>

                            <tr>

                                <td><?= e($message['id']) ?></td>

                                <td class="message-name">
                                    <?= e($message['name']) ?>
                                </td>

                                <td class="email">
                                    <?= e($message['email']) ?>
                                </td>

                                <td class="subject">
                                    <?= e($message['subject']) ?>
                                </td>

                                <td>

                                    <?php if (!empty($message['is_read'])): ?>

                                        <span class="status status-read">
                                            Read
                                        </span>

                                    <?php else: ?>

                                        <span class="status status-unread">
                                            Unread
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= e(formatDate($message['created_at'])) ?>
                                </td>

                                <td>
                                    <a
                                        href="view.php?id=<?= e($message['id']) ?>"
                                        class="view-btn"
                                    >
                                        View Message →
                                    </a>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

        <div class="footer">
            Showing <?= $totalMessages ?> message(s)
        </div>

    </div>

</div>

</body>
</html>
