
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Retrieve all skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY id DESC");
$skills = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills | DevPortfolio</title>
</head>
<body>

    <h1>Manage My Skills</h1>

    <p>View and manage your programming skills.</p>

    <p>
        <a href="create.php">+ Add New Skill</a>
    </p>

    <hr>

    <h2>All Skills</h2>

    <?php if (empty($skills)): ?>

        <p>No skills found. Add your first skill.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Skill Name</th>
                    <th>Category</th>
                    <th>Proficiency</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($skills as $skill): ?>

                    <tr>
                        <td><?= e($skill['id']) ?></td>
                        <td><?= e($skill['name']) ?></td>
                        <td><?= e($skill['category']) ?></td>
                        <td><?= e($skill['proficiency']) ?>%</td>

                        <td>
                            <a href="edit.php?id=<?= e($skill['id']) ?>">Edit</a>
                            |
                            <a href="delete.php?id=<?= e($skill['id']) ?>">Delete</a>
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
