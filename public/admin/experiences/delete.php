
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

// Delete experience
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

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
</head>

<body>

    <h1>Delete Experience</h1>

    <?php if ($error): ?>

        <p style="color:red;">
            <?= e($error) ?>
        </p>

    <?php endif; ?>

    <p>
        Are you sure you want to delete this experience?
    </p>

    <h3><?= e($experience['position']) ?></h3>

    <p><?= e($experience['company']) ?></p>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <button type="submit">Yes, Delete Experience</button>

        <a href="index.php">Cancel</a>

    </form>

</body>

</html>
