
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

$maxFileSize = 2 * 1024 * 1024;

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
            max-width: 950px;
            margin: 0 auto;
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

        .back-btn {
            text-decoration: none;
            background: #1e293b;
            color: #cbd5e1;
            padding: 11px 18px;
            border-radius: 8px;
            border: 1px solid #334155;
            transition: 0.3s;
            font-size: 14px;
        }

        .back-btn:hover {
            background: #334155;
            color: white;
        }

        .form-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .form-heading {
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #263449;
        }

        .form-heading h2 {
            font-size: 19px;
            margin-bottom: 7px;
            color: #f8fafc;
        }

        .form-heading p {
            color: #94a3b8;
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 22px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
        }

        .required {
            color: #22d3ee;
        }

        input[type="text"],
        input[type="url"],
        textarea {
            width: 100%;
            background: #0b1120;
            color: #f8fafc;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 13px 15px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
            font-family: inherit;
        }

        input:focus,
        textarea:focus {
            border-color: #22d3ee;
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.1);
        }

        input::placeholder,
        textarea::placeholder {
            color: #64748b;
        }

        textarea {
            resize: vertical;
            min-height: 140px;
            line-height: 1.6;
        }

        input[type="file"] {
            width: 100%;
            background: #0b1120;
            color: #94a3b8;
            border: 1px dashed #475569;
            border-radius: 8px;
            padding: 13px;
            font-size: 13px;
        }

        input[type="file"]::file-selector-button {
            background: #164e63;
            color: #67e8f9;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            margin-right: 12px;
            cursor: pointer;
        }

        .help-text {
            font-size: 12px;
            color: #64748b;
        }

        .featured-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #0b1120;
            border: 1px solid #334155;
            padding: 16px;
            border-radius: 9px;
            cursor: pointer;
        }

        .featured-box input {
            width: 17px;
            height: 17px;
            accent-color: #06b6d4;
            cursor: pointer;
        }

        .featured-box label {
            cursor: pointer;
        }

        .featured-box small {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: normal;
            margin-top: 4px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 12px;
            padding-top: 25px;
            border-top: 1px solid #263449;
        }

        .cancel-btn,
        .save-btn {
            text-decoration: none;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .cancel-btn {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
        }

        .cancel-btn:hover {
            background: #334155;
        }

        .save-btn {
            background: #06b6d4;
            color: #082f49;
            border: none;
        }

        .save-btn:hover {
            background: #22d3ee;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 182, 212, 0.2);
        }

        @media (max-width: 650px) {
            body {
                padding: 25px 14px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .full-width {
                grid-column: auto;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .cancel-btn,
            .save-btn {
                text-align: center;
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <div class="page-header">
        <div>
            <h1>Add New Project</h1>
            <p>Create and publish a new project in your portfolio.</p>
        </div>

        <a href="index.php" class="back-btn">
            ← Back to Projects
        </a>
    </div>

    <div class="form-card">

        <div class="form-heading">
            <h2>Project Information</h2>
            <p>Complete the information below to add your project.</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrfToken()) ?>"
            >

            <div class="form-grid">

                <div class="form-group full-width">
                    <label>
                        Project Title <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        placeholder="Example: Student Management System"
                        value="<?= e($_POST['title'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group full-width">
                    <label>Project Description</label>

                    <textarea
                        name="description"
                        rows="5"
                        placeholder="Describe your project, its purpose and main features..."
                    ><?= e($_POST['description'] ?? '') ?></textarea>
                </div>

                <div class="form-group full-width">
                    <label>Project Image</label>

                    <input
                        type="file"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <span class="help-text">
                        Supported formats: JPG, PNG and WebP. Maximum size: 2 MB.
                    </span>
                </div>

                <div class="form-group">
                    <label>Live Project URL</label>

                    <input
                        type="url"
                        name="project_url"
                        placeholder="https://example.com"
                        value="<?= e($_POST['project_url'] ?? '') ?>"
                    >
                </div>

                <div class="form-group">
                    <label>GitHub Repository URL</label>

                    <input
                        type="url"
                        name="github_url"
                        placeholder="https://github.com/username/project"
                        value="<?= e($_POST['github_url'] ?? '') ?>"
                    >
                </div>

                <div class="form-group full-width">
                    <div class="featured-box">
                        <input
                            type="checkbox"
                            name="featured"
                            value="1"
                            id="featured"
                            <?= isset($_POST['featured']) ? 'checked' : '' ?>
                        >

                        <label for="featured">
                            Mark as Featured Project
                            <small>
                                Featured projects can appear prominently on your portfolio homepage.
                            </small>
                        </label>
                    </div>
                </div>

            </div>

            <div class="form-actions">

                <a href="index.php" class="cancel-btn">
                    Cancel
                </a>

                <button type="submit" class="save-btn">
                    + Save Project
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
