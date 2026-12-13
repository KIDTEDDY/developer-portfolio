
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

$username = e($_SESSION['admin_username']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 255px;
            background: #111827;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: 700;
            padding: 0 12px 35px;
        }

        .brand span {
            color: #38bdf8;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 20px 12px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 6px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1e40af;
            color: white;
        }

        .sidebar .logout {
            margin-top: 35px;
            color: #fca5a5;
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
        }

        .topbar {
            background: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e5e7eb;
        }

        .topbar h2 {
            font-size: 21px;
        }

        .admin-info {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
        }

        .content {
            padding: 35px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-size: 27px;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
            font-size: 14px;
        }

        /* STATISTICS */

        .section-heading {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 13px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 3px 12px rgba(0,0,0,0.03);
            transition: 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.07);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .blue { background: #dbeafe; }
        .green { background: #dcfce7; }
        .purple { background: #f3e8ff; }
        .orange { background: #ffedd5; }

        .stat-card h3 {
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 9px;
        }

        .stat-card p {
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
        }

        /* MANAGEMENT */

        .management-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .management-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
            text-decoration: none;
            color: #1e293b;
            transition: 0.2s;
        }

        .management-card:hover {
            border-color: #2563eb;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .management-card .icon {
            font-size: 25px;
            margin-bottom: 14px;
        }

        .management-card h3 {
            font-size: 15px;
            margin-bottom: 7px;
        }

        .management-card p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .footer {
            padding: 25px 35px;
            color: #94a3b8;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .management-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .brand {
                padding: 5px 10px 15px;
            }

            .sidebar nav {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .menu-title {
                display: none;
            }

            .sidebar a {
                white-space: nowrap;
                margin: 0;
                padding: 10px;
            }

            .sidebar .logout {
                margin-top: 0;
            }

            .topbar {
                padding: 18px;
                gap: 12px;
            }

            .content {
                padding: 20px;
            }

            .stats,
            .management-grid {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
            Dev<span>Portfolio.</span>
        </div>

        <p class="menu-title">MAIN MENU</p>

        <nav>
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="profile.php">👤 My Profile</a>
            <a href="projects/index.php">💻 Projects</a>
            <a href="skills/index.php">⚡ Skills</a>
            <a href="certificates/index.php">🏆 Certificates</a>
            <a href="education/index.php">🎓 Education</a>
            <a href="experiences/index.php">💼 Experiences</a>
            <a href="messages/index.php">✉️ Messages</a>
            <a href="settings/index.php">⚙️ Settings</a>
        </nav>

        <a href="logout.php" class="logout">↪ Logout</a>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="main">

        <header class="topbar">

            <h2>Admin Dashboard</h2>

            <div class="admin-info">
                👤 <?= $username ?>
            </div>

        </header>


        <section class="content">

            <div class="welcome">
                <h1>Welcome back, <?= $username ?> 👋</h1>
                <p>Manage your developer portfolio from one place.</p>
            </div>


            <!-- STATISTICS -->

            <h2 class="section-heading">Dashboard Overview</h2>

            <div class="stats">

                <div class="stat-card">
                    <div class="stat-icon blue">💻</div>
                    <h3>Total Projects</h3>
                    <p><?= e($projects) ?></p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">⚡</div>
                    <h3>Total Skills</h3>
                    <p><?= e($skills) ?></p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">🏆</div>
                    <h3>Certificates</h3>
                    <p><?= e($certificates) ?></p>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">✉️</div>
                    <h3>Unread Messages</h3>
                    <p><?= e($messages) ?></p>
                </div>

            </div>


            <!-- MANAGEMENT -->

            <h2 class="section-heading">Management Center</h2>

            <div class="management-grid">

                <a href="profile.php" class="management-card">
                    <div class="icon">👤</div>
                    <h3>Manage Profile</h3>
                    <p>Update your personal information and profile details.</p>
                </a>

                <a href="projects/index.php" class="management-card">
                    <div class="icon">💻</div>
                    <h3>Manage Projects</h3>
                    <p>Add, edit and delete your portfolio projects.</p>
                </a>

                <a href="skills/index.php" class="management-card">
                    <div class="icon">⚡</div>
                    <h3>Manage Skills</h3>
                    <p>Organize your technical and professional skills.</p>
                </a>

                <a href="certificates/index.php" class="management-card">
                    <div class="icon">🏆</div>
                    <h3>Manage Certificates</h3>
                    <p>Showcase your achievements and certifications.</p>
                </a>

                <a href="education/index.php" class="management-card">
                    <div class="icon">🎓</div>
                    <h3>Manage Education</h3>
                    <p>Update your academic background.</p>
                </a>

                <a href="experiences/index.php" class="management-card">
                    <div class="icon">💼</div>
                    <h3>Manage Experiences</h3>
                    <p>Maintain your work and practical experience.</p>
                </a>

                <a href="messages/index.php" class="management-card">
                    <div class="icon">✉️</div>
                    <h3>Manage Messages</h3>
                    <p>Read and manage messages from visitors.</p>
                </a>

                <a href="settings/index.php" class="management-card">
                    <div class="icon">⚙️</div>
                    <h3>Manage Settings</h3>
                    <p>Configure your portfolio website.</p>
                </a>

            </div>

        </section>


        <footer class="footer">
            © <?= date('Y') ?> DevPortfolio. All rights reserved.
        </footer>

    </main>

</div>

</body>
</html>
