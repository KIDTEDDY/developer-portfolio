
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$stmt = $pdo->query(
    "SELECT * FROM settings ORDER BY setting_key ASC"
);

$settings = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Settings | DevPortfolio</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <h1>Manage Portfolio Settings</h1>

    <p>Manage your website information and configuration.</p>

    <p>
        <a href="create.php">+ Add New Setting</a>
    </p>

    <hr>

    <h2>All Settings</h2>

    <?php if (empty($settings)): ?>

        <p>No settings found. Add your first setting.</p>

    <?php else: ?>

        <table border="1" cellpadding="10">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Setting Key</th>
                    <th>Setting Value</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($settings as $setting): ?>

                    <tr>

                        <td><?= e($setting['id']) ?></td>

                        <td><?= e($setting['setting_key']) ?></td>

                        <td><?= e($setting['setting_value']) ?></td>

                        <td>
                            <a href="edit.php?id=<?= e($setting['id']) ?>">
                                Edit
                            </a>

                            |

                            <a href="delete.php?id=<?= e($setting['id']) ?>">
                                Delete
                            </a>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <p>
        <a href="../dashboard.php">Back to Dashboard</a>
    </p>

</body>

</html>
