
<?php

require_once __DIR__ . '/../../app/middleware/auth.php';
require_once __DIR__ . '/../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

// Dashboard statistics
$projects = (int) $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$skills = (int) $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$certificates = (int) $pdo->query("SELECT COUNT(*) FROM certificates")->fetchColumn();
$messages = (int) $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();

$adminUsername = $_SESSION['admin_username'] ?? 'Administrator';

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

        :root {
            --background: #171717;
            --sidebar: #242424;
            --card: #242424;
            --card-hover: #242424;
            --border: #3a3a3a;
            --primary: #ffffff;
            --primary-light: #ffffff;
            --text: #e5e7eb;
            --muted: #94a3b8;
            --green: #34d399;
            --yellow: #fbbf24;
        }

        body {
            background: var(--background);
            color: var(--text);
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        a {
            -webkit-tap-highlight-color: transparent;
        }

        /* MAIN LAYOUT */

        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 260px;
            background: var(--sidebar);
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }

        .brand {
            padding: 0 12px 30px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 25px;
        }

        .brand h2 {
            color: var(--primary-light);
            font-size: 25px;
        }

        .brand p {
            color: var(--muted);
            font-size: 11px;
            margin-top: 7px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .nav-label {
            color: #a3a3a3;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .sidebar nav {
            flex: 1;
        }

        .sidebar nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 6px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            border-radius: 9px;
            transition: .25s;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
            background: #383838;
            color: #fff;
        }

        .sidebar nav a.active {
            border-left: 3px solid var(--primary-light);
        }

        .nav-icon {
            width: 22px;
            text-align: center;
            font-size: 17px;
        }

        .logout {
            display: block;
            text-decoration: none;
            color: #fca5a5;
            background: rgba(239, 68, 68, .10);
            padding: 13px 15px;
            border-radius: 9px;
            margin-top: 25px;
            font-size: 14px;
            transition: .25s;
        }

        .logout:hover {
            background: #7f1d1d;
            color: white;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 35px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 35px;
        }

        .welcome h1 {
            font-size: 29px;
            margin-bottom: 9px;
        }

        .welcome h1 span {
            color: var(--primary-light);
        }

        .welcome p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.6;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 11px 16px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #383838;
            color: var(--primary-light);
            border-radius: 50%;
            font-size: 18px;
            font-weight: bold;
        }

        .admin-info strong {
            display: block;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .admin-info span {
            color: var(--muted);
            font-size: 11px;
        }

        /* SECTION HEADING */

        .section-heading {
            font-size: 19px;
            margin-bottom: 18px;
        }

        /* STATISTICS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: linear-gradient(145deg, #242424, #242424);
            border: 1px solid var(--border);
            padding: 22px;
            border-radius: 13px;
            transition: .25s;
            min-width: 0;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
        }

        .stat-top h3 {
            color: var(--muted);
            font-size: 13px;
            font-weight: normal;
        }

        .stat-icon {
            width: 39px;
            height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(6, 182, 212, .12);
            color: var(--primary-light);
            border-radius: 10px;
            font-size: 19px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary-light);
        }

        .stat-description {
            color: #a3a3a3;
            font-size: 11px;
            margin-top: 7px;
        }

        .messages-stat .stat-icon {
            background: rgba(251, 191, 36, .12);
            color: var(--yellow);
        }

        .messages-stat .stat-number {
            color: var(--yellow);
        }

        /* MANAGEMENT CENTER */

        .management-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .management-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .management-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .management-card {
            position: relative;
            display: block;
            min-height: 175px;
            padding: 22px;
            background: linear-gradient(145deg, #242424, #242424);
            border: 1px solid var(--border);
            border-radius: 13px;
            color: var(--text);
            text-decoration: none;
            overflow: hidden;
            transition: .25s;
        }

        .management-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            background: var(--card-hover);
            box-shadow: 0 12px 28px rgba(6, 182, 212, .08);
        }

        .management-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(6, 182, 212, .12);
            color: var(--primary-light);
            border-radius: 11px;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .management-card h3 {
            font-size: 16px;
            margin-bottom: 9px;
        }

        .management-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .card-arrow {
            position: absolute;
            right: 20px;
            bottom: 19px;
            color: var(--primary-light);
            font-size: 18px;
            transition: .25s;
        }

        .management-card:hover .card-arrow {
            transform: translateX(5px);
        }

        /* MESSAGE SHORTCUT */

        .message-notice {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            padding: 18px 20px;
            margin-top: 25px;
            border: 1px solid rgba(251, 191, 36, .25);
            background: rgba(251, 191, 36, .06);
            border-radius: 12px;
        }

        .message-notice p {
            color: var(--muted);
            font-size: 13px;
        }

        .message-notice strong {
            color: var(--yellow);
        }

        .message-notice a {
            color: var(--yellow);
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
        }

        .message-notice a:hover {
            text-decoration: underline;
        }

        /* FOOTER */

        .dashboard-footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            color: #a3a3a3;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */

        @media (max-width: 1150px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .management-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .admin-layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                padding-bottom: 17px;
                margin-bottom: 17px;
            }

            .sidebar nav {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 5px;
            }

            .sidebar nav a {
                margin: 0;
                padding: 11px 9px;
                font-size: 12px;
            }

            .logout {
                margin-top: 15px;
            }

            .main-content {
                padding: 23px 17px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .admin-profile {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .stats-grid,
            .management-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                align-items: flex-start;
            }

            .stat-card {
                padding: 19px;
            }

            .management-card {
                min-height: 155px;
            }
            .brand-logo {
    color: #ffffff;
    text-decoration: none;
    font-size: 24px;
    font-weight: 800;
    letter-spacing: 1px;
}

.brand-logo:hover {
    color: #bdbdbd;
}


    </style>
<link rel="stylesheet" href="/assets/css/admin.css?v=3">
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="brand">
    		<h2>
      		<a href="/#home" class="brand-logo">TEWODROS Y.</a>
   		</h2>
    		<p>Administration Panel</p>
	</div>

        <p class="nav-label">Main Menu</p>

        <nav>

            <a href="dashboard.php" class="active">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="profile.php">
                <span class="nav-icon">◉</span>
                Manage Profile
            </a>

            <a href="projects/index.php">
                <span class="nav-icon">▣</span>
                Manage Projects
            </a>

            <a href="skills/index.php">
                <span class="nav-icon">✦</span>
                Manage Skills
            </a>

            <a href="education/index.php">
                <span class="nav-icon">▤</span>
                Education
            </a>

            <a href="experiences/index.php">
                <span class="nav-icon">◷</span>
                Experiences
            </a>

            <a href="certificates/index.php">
                <span class="nav-icon">♧</span>
                Certificates
            </a>

            <a href="messages/index.php">
                <span class="nav-icon">✉</span>
                Messages
            </a>

            <a href="settings/index.php">
                <span class="nav-icon">⚙</span>
                Settings
            </a>

        </nav>

        <a href="logout.php" class="logout">
            ↪ Logout
        </a>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <!-- TOP BAR -->

        <div class="topbar">

            <div class="welcome">

                <h1>
                    Welcome,
                    <span><?= e($adminUsername) ?></span>!
                </h1>

                <p>
                    Here's an overview of your developer portfolio.
                    Manage everything from one place.
                </p>

            </div>

            <div class="admin-profile">

                <div class="avatar">
                    <?= e(strtoupper(substr($adminUsername, 0, 1))) ?>
                </div>

                <div class="admin-info">
                    <strong><?= e($adminUsername) ?></strong>
                    <span>Administrator</span>
                </div>

            </div>

        </div>

        <!-- STATISTICS -->

        <h2 class="section-heading">Dashboard Overview</h2>

        <div class="stats-grid">

            <div class="stat-card">

                <div class="stat-top">
                    <h3>Total Projects</h3>
                    <div class="stat-icon">▣</div>
                </div>

                <div class="stat-number"><?= e($projects) ?></div>

                <p class="stat-description">Projects in your portfolio</p>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <h3>Total Skills</h3>
                    <div class="stat-icon">✦</div>
                </div>

                <div class="stat-number"><?= e($skills) ?></div>

                <p class="stat-description">Technical skills listed</p>

            </div>

            <div class="stat-card">

                <div class="stat-top">
                    <h3>Certificates</h3>
                    <div class="stat-icon">♧</div>
                </div>

                <div class="stat-number"><?= e($certificates) ?></div>

                <p class="stat-description">Certificates and achievements</p>

            </div>

            <div class="stat-card messages-stat">

                <div class="stat-top">
                    <h3>Unread Messages</h3>
                    <div class="stat-icon">✉</div>
                </div>

                <div class="stat-number"><?= e($messages) ?></div>

                <p class="stat-description">Messages waiting for your attention</p>

            </div>

        </div>

        <!-- MANAGEMENT CENTER -->

        <div class="management-heading">

            <h2 class="section-heading">Management Center</h2>

            <p>Manage your portfolio content</p>

        </div>

        <div class="management-grid">

            <a href="profile.php" class="management-card">

                <div class="management-icon">◉</div>

                <h3>Manage Profile</h3>

                <p>Update your name, personal information and biography.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="projects/index.php" class="management-card">

                <div class="management-icon">▣</div>

                <h3>Manage Projects</h3>

                <p>Add, edit and organize your software development projects.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="skills/index.php" class="management-card">

                <div class="management-icon">✦</div>

                <h3>Manage Skills</h3>

                <p>Organize your programming languages and technical skills.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="education/index.php" class="management-card">

                <div class="management-icon">▤</div>

                <h3>Manage Education</h3>

                <p>Update your academic background and qualifications.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="experiences/index.php" class="management-card">

                <div class="management-icon">◷</div>

                <h3>Manage Experiences</h3>

                <p>Add and update your professional experience records.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="certificates/index.php" class="management-card">

                <div class="management-icon">♧</div>

                <h3>Manage Certificates</h3>

                <p>Showcase your professional certificates and achievements.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="messages/index.php" class="management-card">

                <div class="management-icon">✉</div>

                <h3>Manage Messages</h3>

                <p>Read and respond to messages from portfolio visitors.</p>

                <span class="card-arrow">→</span>

            </a>

            <a href="settings/index.php" class="management-card">

                <div class="management-icon">⚙</div>

                <h3>Manage Settings</h3>

                <p>Configure and maintain your portfolio settings.</p>

                <span class="card-arrow">→</span>

            </a>

        </div>

        <!-- UNREAD MESSAGE NOTICE -->

        <?php if ($messages > 0): ?>

            <div class="message-notice">

                <p>
                    You have <strong><?= e($messages) ?> unread message(s)</strong>
                    waiting for your attention.
                </p>

                <a href="messages/index.php">
                    View Messages →
                </a>

            </div>

        <?php endif; ?>

        <!-- FOOTER -->

        <footer class="dashboard-footer">

            © <?= date('Y') ?> DevPortfolio. All rights reserved.

        </footer>

    </main>

</div>

</body>
</html>
