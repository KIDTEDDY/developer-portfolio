
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Retrieve all certificates
$stmt = $pdo->query(
    "SELECT * FROM certificates ORDER BY id DESC"
);

$certificates = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Certificates | DevPortfolio</title>
</head>

<body>

    <h1>Manage My Certificates</h1>

    <p>Manage your professional certificates and achievements.</p>

    <p>
        <a href="create.php">+ Add New Certificate</a>
    </p>

    <hr>

    <h2>All Certificates</h2>

    <?php if (empty($certificates)): ?>

        <p>No certificates found. Add your first certificate.</p>

    <?php else: ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Certificate Title</th>
                    <th>Issuing Organization</th>
                    <th>Issue Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($certificates as $certificate): ?>

                    <tr>

                        <td><?= e($certificate['id']) ?></td>

                        <td><?= e($certificate['title']) ?></td>

                        <td>
                            <?= e($certificate['issuing_organization']) ?>
                        </td>

                        <td>
                            <?= e(formatDate($certificate['issue_date'])) ?>
                        </td>

                        <td>

                            <a href="edit.php?id=<?= e($certificate['id']) ?>">
                                Edit
                            </a>

                            |

                            <a href="delete.php?id=<?= e($certificate['id']) ?>">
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
