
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

    <title>View Message | DevPortfolio</title>
</head>

<body>

    <h1>Message Details</h1>

    <hr>

    <p>
        <strong>Name:</strong>
        <?= e($message['name']) ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?= e($message['email']) ?>
    </p>

    <p>
        <strong>Subject:</strong>
        <?= e($message['subject']) ?>
    </p>

    <p>
        <strong>Date:</strong>
        <?= e(formatDate($message['created_at'])) ?>
    </p>

    <p>
        <strong>Status:</strong>
        Read
    </p>

    <hr>

    <h2>Message Content</h2>

    <p style="white-space: pre-wrap;"><?= e($message['message']) ?></p>

    <hr>

    <p>
        <a href="mailto:<?= e($message['email']) ?>">
            Reply by Email
        </a>
    </p>

    <p>
        <a href="index.php">Back to Messages</a>
    </p>

</body>
</html>
