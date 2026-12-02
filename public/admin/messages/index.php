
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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Messages | DevPortfolio</title>
</head>

<body>

    <h1>Contact Messages</h1>

    <p>View messages sent by visitors to your portfolio.</p>

    <hr>

    <h2>All Messages</h2>

    <?php if (empty($messages)): ?>

        <p>No messages received yet.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($messages as $message): ?>

                    <tr>

                        <td><?= e($message['id']) ?></td>

                        <td><?= e($message['name']) ?></td>

                        <td><?= e($message['email']) ?></td>

                        <td><?= e($message['subject']) ?></td>

                        <td>
                            <?= !empty($message['is_read']) ? 'Read' : 'Unread' ?>
                        </td>

                        <td><?= e(formatDate($message['created_at'])) ?></td>

                        <td>
                            <a href="view.php?id=<?= e($message['id']) ?>">
                                View
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <br>

    <a href="../dashboard.php">Back to Dashboard</a>

</body>
</html>
