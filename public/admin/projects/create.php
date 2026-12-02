
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$uploadDirectory = __DIR__ . '/../../uploads/projects/';

$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/webp' => 'webp'
];

$maxFileSize = 2 * 1024 * 1024; // 2 MB

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $projectUrl = trim($_POST['project_url'] ?? '');
        $githubUrl = trim($_POST['github_url'] ?? '');
        $featured = isset($_POST['featured']) ? 1 : 0;

        $imageName = null;

        if ($title === '') {

            $error = 'Project title is required.';

        } elseif (
            ($projectUrl !== '' && !filter_var($projectUrl, FILTER_VALIDATE_URL)) ||
            ($githubUrl !== '' && !filter_var($githubUrl, FILTER_VALIDATE_URL))
        ) {

            $error = 'Please enter valid project URLs.';

        } else {

            // Validate uploaded image
            if (
                isset($_FILES['image']) &&
                $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                $file = $_FILES['image'];

                if ($file['error'] !== UPLOAD_ERR_OK) {

                    $error = 'Image upload failed.';

                } elseif ($file['size'] > $maxFileSize) {

                    $error = 'Image must not exceed 2 MB.';

                } elseif (!is_uploaded_file($file['tmp_name'])) {

                    $error = 'Invalid uploaded file.';

                } else {

                    $mimeType = (new finfo(FILEINFO_MIME_TYPE))
                        ->file($file['tmp_name']);

                    if (!isset($allowedTypes[$mimeType])) {

                        $error = 'Only JPG, PNG and WebP images are allowed.';

                    } elseif (getimagesize($file['tmp_name']) === false) {

                        $error = 'The uploaded file is not a valid image.';

                    } else {

                        $extension = $allowedTypes[$mimeType];

                        $imageName = bin2hex(random_bytes(16))
                            . '.' . $extension;
                    }
                }
            }

            if ($error === '') {

                if (
                    $imageName !== null &&
                    !is_dir($uploadDirectory) &&
                    !mkdir($uploadDirectory, 0755, true)
                ) {
                    $error = 'Unable to create upload directory.';
                }

                if (
                    $error === '' &&
                    $imageName !== null &&
                    !is_writable($uploadDirectory)
                ) {
                    $error = 'Upload directory is not writable.';
                }

                if ($error === '') {

                    if (
                        $imageName !== null &&
                        !move_uploaded_file(
                            $_FILES['image']['tmp_name'],
                            $uploadDirectory . $imageName
                        )
                    ) {
                        $error = 'Unable to save uploaded image.';
                    } else {

                        try {

                            $sql = "INSERT INTO projects
                                    (title, description, image,
                                     project_url, github_url, featured)
                                    VALUES (?, ?, ?, ?, ?, ?)";

                            $stmt = $pdo->prepare($sql);

                            $stmt->execute([
                                $title,
                                $description,
                                $imageName,
                                $projectUrl,
                                $githubUrl,
                                $featured
                            ]);

                            redirect('index.php');

                        } catch (Throwable $e) {

                            if ($imageName !== null) {
                                $imagePath = $uploadDirectory . $imageName;

                                if (is_file($imagePath)) {
                                    unlink($imagePath);
                                }
                            }

                            error_log($e->getMessage());
                            $error = 'Unable to save project. Please try again.';
                        }
                    }
                }
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Project | DevPortfolio</title>
</head>

<body>

    <h1>Add New Project</h1>

    <p>Enter your project information below.</p>

    <?php if ($error): ?>
        <p style="color:red;">
            <?= e($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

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
                placeholder="Example: Student Management System"
                required
            >
        </p>

        <p>
            <label>Project Description</label><br>
            <textarea
                name="description"
                rows="5"
                placeholder="Describe your project..."
            ></textarea>
        </p>

        <p>
            <label>Project Image (JPG, PNG, WebP)</label><br>
            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            >
            <small>Maximum image size: 2 MB.</small>
        </p>

        <p>
            <label>Live Project URL</label><br>
            <input
                type="url"
                name="project_url"
                placeholder="https://example.com"
            >
        </p>

        <p>
            <label>GitHub Repository URL</label><br>
            <input
                type="url"
                name="github_url"
                placeholder="https://github.com/username/project"
            >
        </p>

        <p>
            <label>
                <input type="checkbox" name="featured" value="1">
                Mark as Featured Project
            </label>
        </p>

        <button type="submit">Save Project</button>

    </form>

    <p>
        <a href="index.php">Back to Projects</a>
    </p>

</body>
</html>

