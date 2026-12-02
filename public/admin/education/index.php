
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Get all education records
$stmt = $pdo->query(
    "SELECT * FROM education ORDER BY id DESC"
);

$educationRecords = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Education | DevPortfolio</title>
</head>

<body>

    <h1>Manage My Education</h1>

    <p>Manage your academic background and qualifications.</p>

    <p>
        <a href="create.php">+ Add Education</a>
    </p>

    <hr>

    <h2>Education Records</h2>

    <?php if (empty($educationRecords)): ?>

        <p>No education records found. Add your first education record.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Institution</th>
                    <th>Qualification</th>
                    <th>Field of Study</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($educationRecords as $education): ?>

                    <tr>

                        <td><?= e($education['id']) ?></td>

                        <td><?= e($education['institution']) ?></td>

                        <td><?= e($education['qualification']) ?></td>

                        <td><?= e($education['field_of_study']) ?></td>

                        <td><?= e(formatDate($education['start_date'])) ?></td>

                        <td>
                            <?= e($education['end_date'] ? formatDate($education['end_date']) : 'Present') ?>
                        </td>

                        <td>

                            <a href="edit.php?id=<?= e($education['id']) ?>">
                                Edit
                            </a>

                            |

                            <a href="delete.php?id=<?= e($education['id']) ?>">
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
