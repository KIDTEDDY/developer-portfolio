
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

    <link rel="stylesheet" href="/assets/css/admin.css?v=4">

    <style>
        .settings-content {
            max-width: 1400px;
            width: 100%;
            margin: auto;
        }

        .settings-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .settings-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .settings-header p {
            color: #a3a3a3;
            font-size: 14px;
        }

        .add-setting-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #fff;
            color: #171717;
            padding: 12px 19px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: .25s;
        }

        .add-setting-btn:hover {
            background: #d4d4d4;
            transform: translateY(-2px);
        }

        .settings-summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .summary-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            padding: 22px;
            border-radius: 13px;
        }

        .summary-card span {
            color: #a3a3a3;
            font-size: 13px;
        }

        .summary-card h2 {
            font-size: 27px;
            margin-top: 10px;
            color: #fff;
        }

        .settings-panel {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 14px;
            overflow: hidden;
        }

        .panel-heading {
            padding: 23px;
            border-bottom: 1px solid #3a3a3a;
        }

        .panel-heading h2 {
            font-size: 18px;
            margin-bottom: 7px;
        }

        .panel-heading p {
            color: #a3a3a3;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .settings-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .settings-table th {
            background: #303030;
            color: #fff;
            padding: 16px 20px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .settings-table td {
            padding: 17px 20px;
            border-bottom: 1px solid #3a3a3a;
            font-size: 13px;
            color: #ddd;
        }

        .settings-table tr:last-child td {
            border-bottom: none;
        }

        .settings-table tbody tr:hover {
            background: #2d2d2d;
        }

        .setting-id {
            color: #a3a3a3;
        }

        .setting-key {
            color: #fff;
            font-weight: 600;
        }

        .setting-value {
            max-width: 400px;
            overflow-wrap: anywhere;
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .action-btn {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .edit-btn {
            background: #383838;
            color: #fff;
            border: 1px solid #555;
        }

        .edit-btn:hover {
            background: #505050;
        }

        .delete-btn {
            background: #3b2424;
            color: #ffaaaa;
            border: 1px solid #633838;
        }

        .delete-btn:hover {
            background: #592c2c;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            font-size: 18px;
        }

        .empty-state p {
            color: #a3a3a3;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .settings-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #3a3a3a;
            color: #888;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 750px) {
            .settings-header {
                align-items: flex-start;
            }

            .settings-header h1 {
                font-size: 23px;
            }

            .settings-summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <h2>DevPortfolio.</h2>
            <p>Administration Panel</p>
        </div>

        <p class="nav-label">Main Menu</p>

        <nav>
            <a href="../dashboard.php">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="../profile.php">
                <span class="nav-icon">◉</span>
                Manage Profile
            </a>

            <a href="../projects/index.php">
                <span class="nav-icon">▣</span>
                Manage Projects
            </a>

            <a href="../skills/index.php">
                <span class="nav-icon">✦</span>
                Manage Skills
            </a>

            <a href="../education/index.php">
                <span class="nav-icon">▤</span>
                Education
            </a>

            <a href="../experiences/index.php">
                <span class="nav-icon">◷</span>
                Experiences
            </a>

            <a href="../certificates/index.php">
                <span class="nav-icon">♧</span>
                Certificates
            </a>

            <a href="../messages/index.php">
                <span class="nav-icon">✉</span>
                Messages
            </a>

            <a href="index.php" class="active">
                <span class="nav-icon">⚙</span>
                Settings
            </a>
        </nav>

        <a href="../logout.php" class="logout">
            <span class="nav-icon">↪</span>
            Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="settings-content">

            <div class="settings-header">
                <div>
                    <h1>Manage Settings</h1>
                    <p>Manage your website information and configuration.</p>
                </div>

                <a href="create.php" class="add-setting-btn">
                    <span>+</span>
                    Add New Setting
                </a>
            </div>

            <!-- SUMMARY -->
            <div class="settings-summary">

                <div class="summary-card">
                    <span>Total Settings</span>
                    <h2><?= count($settings) ?></h2>
                </div>

                <div class="summary-card">
                    <span>Configuration Status</span>
                    <h2><?= !empty($settings) ? 'Active' : 'Empty' ?></h2>
                </div>

            </div>

            <!-- SETTINGS TABLE -->
            <section class="settings-panel">

                <div class="panel-heading">
                    <h2>All Settings</h2>
                    <p>View and manage your portfolio configuration.</p>
                </div>

                <?php if (empty($settings)): ?>

                    <div class="empty-state">
                        <h3>No Settings Found</h3>
                        <p>Add your first setting to configure your website.</p>

                        <a href="create.php" class="add-setting-btn">
                            + Add First Setting
                        </a>
                    </div>

                <?php else: ?>

                    <div class="table-wrapper">

                        <table class="settings-table">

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

                                        <td class="setting-id">
                                            <?= e($setting['id']) ?>
                                        </td>

                                        <td class="setting-key">
                                            <?= e($setting['setting_key']) ?>
                                        </td>

                                        <td class="setting-value">
                                            <?= e($setting['setting_value']) ?>
                                        </td>

                                        <td>
                                            <div class="action-buttons">

                                                <a
                                                    href="edit.php?id=<?= e($setting['id']) ?>"
                                                    class="action-btn edit-btn">
                                                    Edit
                                                </a>

                                                <a
                                                    href="delete.php?id=<?= e($setting['id']) ?>"
                                                    class="action-btn delete-btn">
                                                    Delete
                                                </a>

                                            </div>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php endif; ?>

            </section>

            <footer class="settings-footer">
                DevPortfolio Administration Panel
            </footer>

        </div>

    </main>

</div>

</body>
</html>
