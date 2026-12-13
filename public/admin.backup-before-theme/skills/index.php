
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Retrieve all skills
$stmt = $pdo->query("SELECT * FROM skills ORDER BY id DESC");
$skills = $stmt->fetchAll();

$totalSkills = count($skills);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Skills | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 1150px;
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
            background: #06b6d4;
            color: #082f49;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #22d3ee;
            transform: translateY(-2px);
        }

        .stats-card {
            background: #111827;
            border: 1px solid #263449;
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
            color: #22d3ee;
            font-size: 30px;
            margin-top: 10px;
        }

        .skills-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 14px;
            overflow: hidden;
        }

        .card-header {
            padding: 22px 25px;
            border-bottom: 1px solid #263449;
        }

        .card-header h2 {
            font-size: 18px;
            color: #f8fafc;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #172235;
            color: #94a3b8;
            text-align: left;
            padding: 16px 20px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 17px 20px;
            border-bottom: 1px solid #263449;
            font-size: 14px;
            color: #cbd5e1;
        }

        tbody tr {
            transition: 0.2s;
        }

        tbody tr:hover {
            background: #172235;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .skill-name {
            color: #f8fafc;
            font-weight: 600;
        }

        .category-badge {
            display: inline-block;
            background: rgba(6, 182, 212, 0.1);
            color: #67e8f9;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
        }

        .proficiency {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .progress {
            width: 100px;
            height: 7px;
            background: #334155;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: #06b6d4;
            border-radius: 10px;
        }

        .percentage {
            color: #67e8f9;
            font-weight: 600;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 9px;
        }

        .edit-btn,
        .delete-btn {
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
            <h1>Manage My Skills</h1>
            <p>View, organize and manage your programming skills.</p>
        </div>

        <a href="create.php" class="add-btn">
            + Add New Skill
        </a>

    </div>

    <div class="stats-card">
        <span>Total Skills</span>
        <h2><?= $totalSkills ?></h2>
    </div>

    <div class="skills-card">

        <div class="card-header">
            <h2>All Skills</h2>
        </div>

        <?php if (empty($skills)): ?>

            <div class="empty-state">

                <h3>No Skills Found</h3>

                <p>
                    You haven't added any skills yet.
                    Add your first programming skill.
                </p>

                <a href="create.php" class="add-btn">
                    + Add Your First Skill
                </a>

            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>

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

                                <td class="skill-name">
                                    <?= e($skill['name']) ?>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        <?= e($skill['category']) ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="proficiency">

                                        <div class="progress">
                                            <div
                                                class="progress-bar"
                                                style="width: <?= max(0, min(100, (int) $skill['proficiency'])) ?>%;"
                                            ></div>
                                        </div>

                                        <span class="percentage">
                                            <?= e($skill['proficiency']) ?>%
                                        </span>

                                    </div>

                                </td>

                                <td>

                                    <div class="actions">

                                        <a
                                            href="edit.php?id=<?= e($skill['id']) ?>"
                                            class="edit-btn"
                                        >
                                            Edit
                                        </a>

                                      <a
                                         href="delete.php?id=<?= e($skill['id']) ?>"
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
