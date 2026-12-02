
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission.';
    } else {

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $proficiency = (int) ($_POST['proficiency'] ?? 0);

        if ($name === '') {
            $error = 'Skill name is required.';
        } elseif ($proficiency < 0 || $proficiency > 100) {
            $error = 'Proficiency must be between 0 and 100.';
        } else {

            $sql = "INSERT INTO skills (name, category, proficiency)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $name,
                $category,
                $proficiency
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

    <title>Add Skill | DevPortfolio</title>
</head>
<body>

    <h1>Add New Skill</h1>

    <p>Enter your programming skill information.</p>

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
                placeholder="Example: PHP"
                required
            >
        </p>

        <p>
            <label>Category</label><br>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Frontend">Frontend</option>
                <option value="Backend">Backend</option>
                <option value="Database">Database</option>
                <option value="Programming Language">Programming Language</option>
                <option value="Tools">Tools</option>
                <option value="Other">Other</option>
            </select>
        </p>

        <p>
            <label>Proficiency (%)</label><br>
            <input
                type="number"
                name="proficiency"
                min="0"
                max="100"
                value="70"
                required
            >
        </p>

        <button type="submit">Save Skill</button>

    </form>

    <p>
        <a href="index.php">Back to Skills</a>
    </p>

</body>
</html>
