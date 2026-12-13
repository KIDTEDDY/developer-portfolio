
<?php

require_once __DIR__ . '/../../app/middleware/auth.php';
require_once __DIR__ . '/../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$projects = $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$skills = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$certificates = $pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
$messages = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | DevPortfolio</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0b1120;
            color: #e5e7eb;
            font-family: Arial, sans-serif;
        }

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            background: #111827;
            padding: 30px 20px;
            flex-shrink: 0;
            border-right: 1px solid #293548;
        }

        .sidebar h2 {
            color: #22d3ee;
            font-size: 25px;
            margin-bottom: 35px;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px 15px;
            margin-bottom: 8px;
            border-radius: 9px;
            transition: .3s;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #164e63;
            color: #ffffff;
            transform: translateX(4px);
        }

        .sidebar .logout {
            margin-top: 30px;
            background: #7f1d1d;
            color: white;
        }

        .sidebar .logout:hover {
            background: #991b1b;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            padding: 40px;
            min-width: 0;
        }

        .welcome {
            margin-bottom: 35px;
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .welcome span {
            color: #22d3ee;
        }

        .welcome p {
            color: #94a3b8;
        }

        .section-heading {
            font-size: 22px;
            margin-bottom: 22px;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 45px;
        }

        .stat-card {
            background: linear-gradient(145deg, #172033, #111827);
            border: 1px solid #293548;
            padding: 25px;
            border-radius: 14px;
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: #22d3ee;
        }

        .stat-card h3 {
            color: #94a3b8;
            font-size: 15px;
            margin-bottom: 15px;
        }

        .stat-card p {
            font-size: 34px;
            font-weight: bold;
            color: #22d3ee;
        }

        /* MANAGEMENT CENTER */

        .management-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
            margin-top: 25px;
        }

        .management-card {
            position: relative;
            display: block;
            min-height: 160px;
            padding: 25px;
            background: linear-gradient(145deg, #172033, #111827);
            border: 1px solid #293548;
            border-radius: 16px;
            text-decoration: none;
            color: #e5e7eb;
            transition: all .3s ease;
            overflow: hidden;
        }

        .management-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #22d3ee;
            opacity: 0;
            transition: .3s;
        }

        .management-card:hover {
            transform: translateY(-6px);
            border-color: #22d3ee;
            box-shadow: 0 12px 30px rgba(34, 211, 238, .12);
        }

        .management-card:hover::before {
            opacity: 1;
        }

        .management-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #164e63;
            color: #22d3ee;
            border-radius: 12px;
            font-size: 22px;
            margin-bottom: 17px;
        }

        .management-card h3 {
            color: #22d3ee;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .management-card p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FOOTER */

        .dashboard-footer {
            margin-top: 45px;
            padding-top: 20px;
            border-top: 1px solid #293548;
            color: #64748b;
            font-size: 13px;
        }

        /* RESPONSIVE DESIGN */

        @media (max-width: 1100px) {

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .management-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 700px) {

            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 20px;
            }

            .sidebar h2 {
                margin-bottom: 20px;
            }

            .main-content {
                padding: 22px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .stats-grid,
            .management-grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <h2>DevPortfolio.</h2>

        <a href="dashboard.php" class="active">⌂ Dashboard</a>

        <a href="profile.php">◉ Manage Profile</a>

        <a href="skills/index.php">✦ Manage Skills</a>

        <a href="projects/index.php">▣ Manage Projects</a>

        <a href="certificates/index.php">♧ Certificates</a>

        <a href="education/index.php">▤ Education</a>

        <a href="experiences/index.php">◷ Experiences</a>

        <a href="messages/index.php">✉ Messages</a>

        <a href="settings/index.php">⚙ Settings</a>

        <a href="logout.php" class="logout">↪ Logout</a>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- WELCOME -->

        <div class="welcome">

            <h1>
                Welcome,
                <span><?= e($_SESSION['admin_username']) ?></span>!
            </h1>

            <p>
                Manage your developer portfolio from one place.
            </p>

        </div>

        <!-- STATISTICS -->

        <h2 class="section-heading">Dashboard Overview</h2>

        <div class="stats-grid">

            <div class="stat-card">

                <h3>Total Projects</h3>

                <p><?= e($projects) ?></p>

            </div>

            <div class="stat-card">

                <h3>Total Skills</h3>

                <p><?= e($skills) ?></p>

            </div>

            <div class="stat-card">

                <h3>Total Certificates</h3>

                <p><?= e($certificates) ?></p>

            </div>

            <div class="stat-card">

                <h3>Unread Messages</h3>

                <p><?= e($messages) ?></p>

            </div>

        </div>

        <!-- MANAGEMENT CENTER -->

        <h2 class="section-heading">Management Center</h2>

        <div class="management-grid">

            <a href="profile.php" class="management-card">

                <div class="management-icon">◉</div>

                <h3>Manage Profile</h3>

                <p>Update your name, profile information and biography.</p>

            </a>

            <a href="projects/index.php" class="management-card">

                <div class="management-icon">▣</div>

                <h3>Manage Projects</h3>

                <p>Add, edit and delete your software development projects.</p>

            </a>

            <a href="skills/index.php" class="management-card">

                <div class="management-icon">✦</div>

                <h3>Manage Skills</h3>

                <p>Organize your technical skills and programming languages.</p>

            </a>

            <a href="education/index.php" class="management-card">

                <div class="management-icon">▤</div>

                <h3>Manage Education</h3>

                <p>Update your academic background and qualifications.</p>

            </a>

            <a href="experiences/index.php" class="management-card">

                <div class="management-icon">◷</div>

                <h3>Manage Experiences</h3>

                <p>Add and update your professional experience records.</p>

            </a>

            <a href="certificates/index.php" class="management-card">

                <div class="management-icon">♧</div>

                <h3>Manage Certificates</h3>

                <p>Showcase your professional certificates and achievements.</p>

            </a>

            <a href="messages/index.php" class="management-card">

                <div class="management-icon">✉</div>

                <h3>Manage Messages</h3>

                <p>Read and manage messages sent through your contact form.</p>

            </a>

            <a href="settings/index.php" class="management-card">

                <div class="management-icon">⚙</div>

                <h3>Manage Settings</h3>

                <p>Configure and maintain your portfolio settings.</p>

            </a>

        </div>

        <!-- FOOTER -->

        <div class="dashboard-footer">

            © <?= date('Y') ?> DevPortfolio. Admin Dashboard.

        </div>

    </main>

</div>

</body>
</html>
