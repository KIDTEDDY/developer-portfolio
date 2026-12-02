
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Get all projects
$stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
$projects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Projects | DevPortfolio</title>
</head>
<body>

    <h1>Manage My Projects</h1>

    <p>Manage your software development projects.</p>

    <p>
        <a href="create.php">+ Add New Project</a>
    </p>

    <hr>

    <h2>All Projects</h2>

    <?php if (empty($projects)): ?>

        <p>No projects found. Add your first project.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Project Title</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Featured</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($projects as $project): ?>

                    <tr>

                        <td><?= e($project['id']) ?></td>

                        <td><?= e($project['title']) ?></td>
                        <td>
                        <?php if (!empty($project['image'])): ?>
                            <img
                                src="../../uploads/projects/<?= e($project['image']) ?>"
                                width="100"
                                alt="Project image"
                            >
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                        </td>

                        <td><?= e($project['description']) ?></td>

                        <td>
                            <?= $project['featured'] ? 'Yes' : 'No' ?>
                        </td>

                        <td>
                            <a href="edit.php?id=<?= e($project['id']) ?>">
                                Edit
                            </a>

                            |

                            <a href="delete.php?id=<?= e($project['id']) ?>">
                                Delete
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
