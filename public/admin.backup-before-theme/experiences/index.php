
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

$totalExperiences = count($experiences);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Experience | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1250px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            color: #f8fafc;
            margin-bottom: 8px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: #06b6d4;
            color: #082f49;
        }

        .btn-primary:hover {
            background: #22d3ee;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #1e293b;
            border: 1px solid #334155;
            color: #cbd5e1;
        }

        .btn-secondary:hover {
            background: #334155;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            padding: 22px;
        }

        .stat-card span {
            display: block;
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 30px;
            color: #22d3ee;
        }

        .table-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px;
            border-bottom: 1px solid #263449;
        }

        .table-header h2 {
            font-size: 18px;
            color: #f8fafc;
            margin-bottom: 6px;
        }

        .table-header p {
            font-size: 13px;
            color: #94a3b8;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        thead {
            background: #172235;
        }

        th {
            text-align: left;
            padding: 16px;
            color: #94a3b8;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 17px 16px;
            border-top: 1px solid #263449;
            font-size: 14px;
            color: #cbd5e1;
        }

        tbody tr:hover {
            background: rgba(6, 182, 212, 0.04);
        }

        .company-name {
            color: #f8fafc;
            font-weight: 600;
        }

        .position {
            color: #22d3ee;
        }

        .present-badge {
            display: inline-block;
            padding: 5px 10px;
            background: rgba(34, 197, 94, 0.12);
            color: #4ade80;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .action-links {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-links a {
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .edit-link {
            color: #22d3ee;
        }

        .edit-link:hover {
            color: #67e8f9;
        }

        .delete-link {
            color: #f87171;
        }

        .delete-link:hover {
            color: #fca5a5;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
        }

        .empty-state h3 {
            font-size: 18px;
            color: #f8fafc;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .empty-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 25px;
        }

        @media (max-width: 600px) {
            body {
                padding: 18px 12px;
            }

            .header h1 {
                font-size: 23px;
            }

            .header .btn {
                width: 100%;
            }

            .table-header {
                padding: 18px;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Manage Experience</h1>
            <p>Manage your professional experience, employment and internships.</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            + Add Experience
        </a>

    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <span>Total Experience Records</span>
            <h2><?= $totalExperiences ?></h2>
        </div>

    </div>

    <div class="table-card">

        <div class="table-header">
            <h2>Experience Records</h2>
            <p>View and manage all your professional experience.</p>
        </div>

        <?php if (empty($experiences)): ?>

            <div class="empty-state">

                <div class="empty-icon">💼</div>

                <h3>No Experience Records Found</h3>

                <p>
                    You haven't added any professional experience yet.
                    Start by adding your first record.
                </p>

                <a href="create.php" class="btn btn-primary">
                    + Add Your First Experience
                </a>

            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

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

                                <td>
                                    #<?= e($experience['id']) ?>
                                </td>

                                <td class="company-name">
                                    <?= e($experience['company']) ?>
                                </td>

                                <td class="position">
                                    <?= e($experience['position']) ?>
                                </td>

                                <td>
                                    <?= e(formatDate($experience['start_date'])) ?>
                                </td>

                                <td>
                                    <?php if ($experience['end_date']): ?>

                                        <?= e(formatDate($experience['end_date'])) ?>

                                    <?php else: ?>

                                        <span class="present-badge">
                                            Present
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>

                                    <div class="action-links">

                                        <a
                                            href="edit.php?id=<?= e($experience['id']) ?>"
                                            class="edit-link"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= e($experience['id']) ?>"
                                            class="delete-link"
                                        >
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

    </div>

    <div class="footer">

        <a href="../dashboard.php" class="btn btn-secondary">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>
