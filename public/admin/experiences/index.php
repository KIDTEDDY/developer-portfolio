
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Get all experience records
$stmt = $pdo->query(
    "SELECT * FROM experiences ORDER BY id DESC"
);

$experiences = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Experience | DevPortfolio</title>
</head>

<body>

    <h1>Manage My Experience</h1>

    <p>Manage your professional experience and internships.</p>

    <p>
        <a href="create.php">+ Add Experience</a>
    </p>

    <hr>

    <h2>Experience Records</h2>

    <?php if (empty($experiences)): ?>

        <p>No experience records found. Add your first experience.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Company</th>
                    <th>Position</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($experiences as $experience): ?>

                    <tr>

                        <td><?= e($experience['id']) ?></td>

                        <td><?= e($experience['company']) ?></td>

                        <td><?= e($experience['position']) ?></td>

                        <td>
                            <?= e(formatDate($experience['start_date'])) ?>
                        </td>

                        <td>
                            <?= e($experience['end_date'] ? formatDate($experience['end_date']) : 'Present') ?>
                        </td>

                        <td>

                            <a href="edit.php?id=<?= e($experience['id']) ?>">
                                Edit
                            </a>

                            |

                            <a href="delete.php?id=<?= e($experience['id']) ?>">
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
