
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

$totalEducation = count($educationRecords);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Education | DevPortfolio</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #171717;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 28px;
            color: #f8fafc;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .add-btn {
            display: inline-block;
            background: #ffffff;
            color: #082f49;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #ffffff;
            transform: translateY(-2px);
        }

        .stats-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 25px;
            max-width: 260px;
        }

        .stats-card span {
            color: #94a3b8;
            font-size: 13px;
        }

        .stats-card h2 {
            color: #ffffff;
            font-size: 30px;
            margin-top: 10px;
        }

        .education-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #3a3a3a;
        }

        .card-header h2 {
            color: #f8fafc;
            font-size: 18px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #242424;
            color: #94a3b8;
            text-align: left;
            padding: 16px 18px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 17px 18px;
            border-bottom: 1px solid #3a3a3a;
            font-size: 13px;
            color: #cbd5e1;
        }

        tbody tr:hover {
            background: #242424;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .institution {
            color: #f8fafc;
            font-weight: 600;
        }

        .qualification {
            display: inline-block;
            background: rgba(6, 182, 212, 0.1);
            color: #67e8f9;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .present {
            color: #4ade80;
            font-weight: 600;
        }

        .actions {
            display: flex;
            gap: 9px;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            transition: 0.2s;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.12);
            color: #93c5fd;
        }

        .edit-btn:hover {
            background: #2563eb;
            color: white;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.12);
            color: #fca5a5;
        }

        .delete-btn:hover {
            background: #dc2626;
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-state h3 {
            color: #f8fafc;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .footer {
            margin-top: 25px;
        }

        .dashboard-link {
            color: #67e8f9;
            text-decoration: none;
            font-size: 14px;
        }

        .dashboard-link:hover {
            color: white;
        }

        @media (max-width: 650px) {

            body {
                padding: 25px 14px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .add-btn {
                width: 100%;
                text-align: center;
            }

            .stats-card {
                max-width: 100%;
            }

            .card-header {
                padding: 18px;
            }
        }

    </style>

    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <div class="page-header">

        <div>
            <h1>Manage My Education</h1>
            <p>Manage your academic background and qualifications.</p>
        </div>

        <a href="create.php" class="add-btn">
            + Add Education
        </a>

    </div>

    <div class="stats-card">

        <span>Total Education Records</span>

        <h2><?= $totalEducation ?></h2>

    </div>

    <div class="education-card">

        <div class="card-header">
            <h2>Education Records</h2>
        </div>

        <?php if (empty($educationRecords)): ?>

            <div class="empty-state">

                <h3>No Education Records Found</h3>

                <p>
                    You haven't added any academic qualifications yet.
                </p>

                <a href="create.php" class="add-btn">
                    + Add Your First Education
                </a>

            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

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

                                <td>
                                    <?= e($education['id']) ?>
                                </td>

                                <td class="institution">
                                    <?= e($education['institution']) ?>
                                </td>

                                <td>

                                    <span class="qualification">
                                        <?= e($education['qualification']) ?>
                                    </span>

                                </td>

                                <td>
                                    <?= e($education['field_of_study']) ?>
                                </td>

                                <td>
                                    <?= e(formatDate($education['start_date'])) ?>
                                </td>

                                <td>

                                    <?php if ($education['end_date']): ?>

                                        <?= e(formatDate($education['end_date'])) ?>

                                    <?php else: ?>

                                        <span class="present">Present</span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit.php?id=<?= e($education['id']) ?>"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                        <a
                                            href="delete.php?id=<?= e($education['id']) ?>"
                                            class="delete-btn"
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

        <a href="../dashboard.php" class="dashboard-link">
            ← Back to Dashboard
        </a>

    </div>

</div>

</body>
</html>

