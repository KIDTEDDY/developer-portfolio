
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

// Find setting
$stmt = $pdo->prepare("SELECT * FROM settings WHERE id = ?");
$stmt->execute([$id]);

$setting = $stmt->fetch();

if (!$setting) {
    redirect('index.php');
}

$error = '';

// Delete setting
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $stmt = $pdo->prepare(
            "DELETE FROM settings WHERE id = ?"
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

    <title>Delete Setting | DevPortfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <h1>Delete Setting</h1>

    <?php if ($error): ?>

        <p style="color:red;">
            <?= e($error) ?>
        </p>

    <?php endif; ?>

    <p>Are you sure you want to delete this setting?</p>

    <h3><?= e($setting['setting_key']) ?></h3>

    <p><?= e($setting['setting_value']) ?></p>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <button type="submit">Yes, Delete Setting</button>

        <a href="index.php">Cancel</a>

    </form>

</body>

</html>
