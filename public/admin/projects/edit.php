
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php');
}

// Find project
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$id]);

$project = $stmt->fetch();

if (!$project) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission.';
    } else {

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $projectUrl = trim($_POST['project_url'] ?? '');
        $githubUrl = trim($_POST['github_url'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;

        if ($title === '') {
            $error = 'Project title is required.';
        } elseif (
            ($projectUrl !== '' && !filter_var($projectUrl, FILTER_VALIDATE_URL)) ||
            ($githubUrl !== '' && !filter_var($githubUrl, FILTER_VALIDATE_URL))
        ) {
            $error = 'Please enter valid project URLs.';
        } else {

            $sql = "UPDATE projects SET
                    title = ?,
                    description = ?,
                    project_url = ?,
                    github_url = ?,
                    featured = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $description,
                $projectUrl,
                $githubUrl,
                $featured,
                $id
            ]);

            redirect('index.php');
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Project | DevPortfolio</title>
</head>
<body>

    <h1>Edit Project</h1>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <p>
            <label>Project Title</label><br>
            <input
                type="text"
                name="title"
                value="<?= e($project['title']) ?>"
                required
            >
        </p>

        <p>
            <label>Description</label><br>
            <textarea name="description" rows="5"><?= e($project['description']) ?></textarea>
        </p>

        <p>
            <label>Live Project URL</label><br>
            <input
                type="url"
                name="project_url"
                value="<?= e($project['project_url']) ?>"
            >
        </p>

        <p>
            <label>GitHub Repository URL</label><br>
            <input
                type="url"
                name="github_url"
                value="<?= e($project['github_url']) ?>"
            >
        </p>

        <p>
            <label>
                <input
                    type="checkbox"
                    name="featured"
                    value="1"
                    <?= $project['featured'] ? 'checked' : '' ?>
                >
                Featured Project
            </label>
        </p>

        <button type="submit">Update Project</button>

    </form>

    <p><a href="index.php">Back to Projects</a></p>

</body>
</html>
