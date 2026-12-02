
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
</head>

<body>

    <h1>Welcome, <?= e($_SESSION['admin_username']) ?>!</h1>

    <p>You are logged in to your developer portfolio dashboard.</p>

    <hr>

    <h2>Dashboard Statistics</h2>

    <div>
        <h3>Total Projects</h3>
        <p><?= e($projects) ?></p>
    </div>

    <div>
        <h3>Total Skills</h3>
        <p><?= e($skills) ?></p>
    </div>

    <div>
        <h3>Total Certificates</h3>
        <p><?= e($certificates) ?></p>
    </div>

    <div>
        <h3>Unread Messages</h3>
        <p><?= e($messages) ?></p>
    </div>

    <hr>
   <h2>Management</h2>

<ul>
    <li><a href="profile.php">Manage Profile</a></li>
    <li><a href="skills/index.php">Manage Skills</a></li>
    <li><a href="projects/index.php">Manage Projects</a></li>
    <li><a href="certificates/index.php">Manage Certificates</a></li>
    <li><a href="education/index.php">Manage Education</a></li>
    <li><a href="experiences/index.php">Manage Experiences</a></li>
    <li><a href="messages/index.php">View Messages</a></li>
    <li><a href="settings/index.php">Manage Settings</a></li>
</ul> 

    <a href="logout.php">Logout</a>

</body>
</html>
