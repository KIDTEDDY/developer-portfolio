
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
$projects = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            padding: 35px 20px;
            font-family: Arial, sans-serif;
            background:
                radial-gradient(circle at top left, #12334b, transparent 40%),
                #171717;
            color: #e5e7eb;
        }

        .container {
            width: 100%;
            max-width: 1250px;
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
            font-size: 30px;
            margin-bottom: 10px;
        }

        .page-header p {
            color: #94a3b8;
            line-height: 1.6;
        }

        .add-button {
            display: inline-block;
            padding: 13px 20px;
            background: #ffffff;
            color: #171717;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: .3s;
        }

        .add-button:hover {
            background: #67e8f9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(34,211,238,.2);
        }

        .projects-card {
            background: linear-gradient(145deg, #242424, #242424);
            border: 1px solid #3a3a3a;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 20px 50px rgba(0,0,0,.2);
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 25px;
        }

        .card-heading h2 {
            color: #ffffff;
            font-size: 21px;
        }

        .project-count {
            color: #94a3b8;
            font-size: 13px;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background: #191919;
        }

        th {
            padding: 16px 13px;
            color: #ffffff;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: .5px;
            border-bottom: 1px solid #3a3a3a;
        }

        td {
            padding: 16px 13px;
            border-bottom: 1px solid #3a3a3a;
            color: #cbd5e1;
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr {
            transition: .2s;
        }

        tbody tr:hover {
            background: rgba(34,211,238,.04);
        }

        .project-image {
            width: 85px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #3a3a3a;
        }

        .no-image {
            color: #a3a3a3;
            font-size: 12px;
        }

        .description {
            max-width: 250px;
            line-height: 1.5;
            color: #94a3b8;
        }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .featured {
            background: rgba(34,197,94,.12);
            color: #86efac;
        }

        .not-featured {
            background: rgba(148,163,184,.12);
            color: #94a3b8;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .action-button {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .edit-button {
            background: rgba(34,211,238,.13);
            color: #ffffff;
        }

        .edit-button:hover {
            background: #ffffff;
            color: #171717;
        }

        .delete-button {
            background: rgba(239,68,68,.13);
            color: #fca5a5;
        }

        .delete-button:hover {
            background: #ef4444;
            color: white;
        }

        .empty-state {
            padding: 55px 20px;
            text-align: center;
            color: #94a3b8;
        }

        .empty-state h3 {
            color: #e5e7eb;
            margin-bottom: 12px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: white;
        }

        @media (max-width: 650px) {
            body {
                padding: 22px 12px;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .add-button {
                width: 100%;
                text-align: center;
            }

            .projects-card {
                padding: 18px 12px;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <header class="page-header">
        <div>
            <h1>Manage My Projects</h1>
            <p>Manage and organize your software development projects.</p>
        </div>

        <a href="create.php" class="add-button">
            + Add New Project
        </a>
    </header>

    <main class="projects-card">

        <div class="card-heading">
            <h2>All Projects</h2>

            <span class="project-count">
                <?= count($projects) ?> Projects
            </span>
        </div>

        <?php if (empty($projects)): ?>

            <div class="empty-state">
                <h3>No Projects Found</h3>
                <p>Add your first project to your portfolio.</p>
            </div>

        <?php else: ?>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Project</th>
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

                                <td>
                                    <strong><?= e($project['title']) ?></strong>
                                </td>

                                <td>
                                    <?php if (!empty($project['image'])): ?>
                                        <img
                                            class="project-image"
                                            src="../../uploads/projects/<?= e($project['image']) ?>"
                                            alt="Project image">
                                    <?php else: ?>
                                        <span class="no-image">No image</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="description">
                                        <?= e($project['description']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if ($project['featured']): ?>
                                        <span class="status featured">Featured</span>
                                    <?php else: ?>
                                        <span class="status not-featured">Regular</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="actions">
                                        <a
                                            class="action-button edit-button"
                                            href="edit.php?id=<?= e($project['id']) ?>">
                                            Edit
                                        </a>

                                        <a
                                            class="action-button delete-button"
                                            href="delete.php?id=<?= e($project['id']) ?>">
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

    </main>

    <a href="../dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
