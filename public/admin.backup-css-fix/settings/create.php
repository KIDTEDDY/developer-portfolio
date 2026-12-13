
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $key = trim($_POST['setting_key'] ?? '');
        $value = trim($_POST['setting_value'] ?? '');

        if ($key === '') {

            $error = 'Setting key is required.';

        } else {

            // Check whether the key already exists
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
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <h1>Add New Setting</h1>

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
                placeholder="Example: site_name"
                required
            >
        </p>

        <p>
            <label>Setting Value</label><br>

            <textarea
                name="setting_value"
                rows="5"
                placeholder="Enter setting value"
            ></textarea>
        </p>

        <button type="submit">Save Setting</button>

    </form>

    <p>
        <a href="index.php">Back to Settings</a>
    </p>

</body>

</html>
