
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

// Find the skill
$stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
$stmt->execute([$id]);

$skill = $stmt->fetch();

if (!$skill) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $proficiency = filter_var(
            $_POST['proficiency'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($name === '') {
            $error = 'Skill name is required.';
        } elseif (
            $proficiency === false ||
            $proficiency < 0 ||
            $proficiency > 100
        ) {
            $error = 'Proficiency must be between 0 and 100.';
        } else {

            $sql = "UPDATE skills
                    SET name = ?, category = ?, proficiency = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $name,
                $category,
                $proficiency,
                $id
            ]);

            redirect('index.php');
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Skill | DevPortfolio</title>
</head>
<body>

    <h1>Edit Skill</h1>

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
            <label>Skill Name</label><br>
            <input
                type="text"
                name="name"
                value="<?= e($skill['name']) ?>"
                required
            >
        </p>

        <p>
            <label>Category</label><br>
            <select name="category" required>
                <?php
                $categories = [
                    'Frontend',
                    'Backend',
                    'Database',
                    'Programming Language',
                    'Tools',
                    'Other'
                ];
                ?>

                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= e($category) ?>"
                        <?= $skill['category'] === $category ? 'selected' : '' ?>
                    >
                        <?= e($category) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label>Proficiency (%)</label><br>
            <input
                type="number"
                name="proficiency"
                min="0"
                max="100"
                value="<?= e($skill['proficiency']) ?>"
                required
            >
        </p>

        <button type="submit">Update Skill</button>

    </form>

    <p><a href="index.php">Back to Skills</a></p>

</body>
</html>
