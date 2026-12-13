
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

$totalCertificates = count($certificates);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Certificates | DevPortfolio</title>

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
            padding: 35px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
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
            color: #f9fafb;
            margin-bottom: 9px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-primary {
            background: #06b6d4;
            color: #082f49;
        }

        .btn-primary:hover {
            background: #22d3ee;
        }

        .stats-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 25px;
            max-width: 260px;
        }

        .stats-card p {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .stats-card h2 {
            color: #22d3ee;
            font-size: 30px;
        }

        .content-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 12px;
            padding: 25px;
        }

        .content-header {
            margin-bottom: 22px;
        }

        .content-header h2 {
            font-size: 20px;
            color: #f9fafb;
            margin-bottom: 7px;
        }

        .content-header p {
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
            min-width: 700px;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #0b1120;
            color: #22d3ee;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px 15px;
            border-bottom: 1px solid #263449;
            font-size: 14px;
            color: #cbd5e1;
        }

        tbody tr:hover {
            background: #172033;
        }

        .certificate-title {
            color: #f1f5f9;
            font-weight: 600;
        }

        .organization {
            color: #94a3b8;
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

        .delete-link {
            color: #f87171;
        }

        .edit-link:hover,
        .delete-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
        }

        .empty-state .icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty-state h3 {
            color: #f9fafb;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #94a3b8;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .footer {
            margin-top: 25px;
        }

        .back-link {
            color: #22d3ee;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .header h1 {
                font-size: 23px;
            }

            .content-card {
                padding: 15px;
            }

            .header .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <div class="container">

        <div class="header">

            <div>
                <h1>Manage Certificates</h1>

                <p>
                    Manage your professional certificates and achievements.
                </p>
            </div>

            <a href="create.php" class="btn btn-primary">
                + Add New Certificate
            </a>

        </div>

        <div class="stats-card">

            <p>Total Certificates</p>

            <h2><?= e($totalCertificates) ?></h2>

        </div>

        <div class="content-card">

            <div class="content-header">

                <h2>All Certificates</h2>

                <p>
                    View, update, or remove your certificates.
                </p>

            </div>

            <?php if (empty($certificates)): ?>

                <div class="empty-state">

                    <div class="icon">🏆</div>

                    <h3>No Certificates Found</h3>

                    <p>
                        You haven't added any certificates yet.
                        Add your first certificate to get started.
                    </p>

                    <a href="create.php" class="btn btn-primary">
                        + Add Your First Certificate
                    </a>

                </div>

            <?php else: ?>

                <div class="table-wrapper">

                    <table>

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

                                    <td>
                                        <?= e($certificate['id']) ?>
                                    </td>

                                    <td class="certificate-title">
                                        <?= e($certificate['title']) ?>
                                    </td>

                                    <td class="organization">
                                        <?= e($certificate['issuing_organization']) ?>
                                    </td>

                                    <td>
                                        <?= e(formatDate($certificate['issue_date'])) ?>
                                    </td>

                                    <td>

                                        <div class="action-links">

                                            <a
                                                href="edit.php?id=<?= e($certificate['id']) ?>"
                                                class="edit-link">
                                                Edit
                                            </a>

                                            <a
                                                href="delete.php?id=<?= e($certificate['id']) ?>"
                                                class="delete-link">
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

            <a href="../dashboard.php" class="back-link">
                ← Back to Dashboard
            </a>

        </div>

    </div>

</body>
</html>
