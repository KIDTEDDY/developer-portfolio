
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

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

// Update setting
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $key = trim($_POST['setting_key'] ?? '');
        $value = trim($_POST['setting_value'] ?? '');

        if ($key === '') {

            $error = 'Setting key is required.';

        } else {

            // Check whether another setting uses this key
            $stmt = $pdo->prepare(
                "SELECT id FROM settings
                 WHERE setting_key = ? AND id != ?"
            );

            $stmt->execute([$key, $id]);

            if ($stmt->fetch()) {

                $error = 'This setting key already exists.';

            } else {

                $stmt = $pdo->prepare(
                    "UPDATE settings
                     SET setting_key = ?, setting_value = ?
                     WHERE id = ?"
                );

                $stmt->execute([$key, $value, $id]);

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

    <title>Edit Setting | DevPortfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <h1>Edit Setting</h1>

    <?php if ($error): ?>

        <p style="color:red;">
            <?= e($error) ?>
        </p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <p>
            <label>Setting Key</label><br>

            <input
                type="text"
                name="setting_key"
                value="<?= e($setting['setting_key']) ?>"
                required
            >
        </p>

        <p>
            <label>Setting Value</label><br>

            <textarea
                name="setting_value"
                rows="5"
            ><?= e($setting['setting_value']) ?></textarea>
        </p>

        <button type="submit">Update Setting</button>

    </form>

    <p>
        <a href="index.php">Back to Settings</a>
    </p>

</body>

</html>
