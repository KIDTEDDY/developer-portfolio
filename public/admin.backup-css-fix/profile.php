<?php

require_once __DIR__ . '/../../app/middleware/auth.php';
require_once __DIR__ . '/../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$success = '';
$error = '';

$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission. Please try again.';
    } else {

        $fullName = trim($_POST['full_name'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
        $aboutMe = trim($_POST['about_me'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $github = trim($_POST['github_url'] ?? '');
        $linkedin = trim($_POST['linkedin_url'] ?? '');

        if ($fullName === '') {
            $error = 'Full name is required.';
        } elseif ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {

            if ($profile) {

                $sql = "UPDATE profile SET
                    full_name = ?,
                    title = ?,
                    bio = ?,
                    about_me = ?,
                    email = ?,
                    phone = ?,
                    location = ?,
                    github_url = ?,
                    linkedin_url = ?
                    WHERE id = ?";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $fullName,
                    $title,
                    $bio,
                    $aboutMe,
                    $email,
                    $phone,
                    $location,
                    $github,
                    $linkedin,
                    $profile['id']
                ]);

            } else {

                $sql = "INSERT INTO profile
                    (full_name, title, bio, about_me, email, phone,
                     location, github_url, linkedin_url)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    $fullName,
                    $title,
                    $bio,
                    $aboutMe,
                    $email,
                    $phone,
                    $location,
                    $github,
                    $linkedin
                ]);
            }

            $success = 'Profile updated successfully!';

            $stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
            $profile = $stmt->fetch();
        }
    }
}

function profileValue(array|false $profile, string $key): string
{
    return $profile ? e($profile[$key] ?? '') : '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Profile | DevPortfolio</title>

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

        .profile-wrapper {
            width: 100%;
            max-width: 950px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-header h1 {
            font-size: 30px;
            margin-bottom: 10px;
            color: #f8fafc;
        }

        .page-header p {
            color: #94a3b8;
            line-height: 1.6;
        }

        .profile-card {
            padding: 35px;
            background: linear-gradient(145deg, #242424, #242424);
            border: 1px solid #3a3a3a;
            border-radius: 18px;
            box-shadow: 0 20px 50px rgba(0,0,0,.25);
        }

        .card-heading {
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid #3a3a3a;
        }

        .card-heading h2 {
            font-size: 21px;
            color: #ffffff;
            margin-bottom: 8px;
        }

        .card-heading p {
            color: #94a3b8;
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #dce8f5;
            font-size: 14px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #3a3a3a;
            border-radius: 9px;
            outline: none;
            background: #191919;
            color: #f8fafc;
            font-family: inherit;
            font-size: 14px;
            transition: .3s;
        }

        input:focus, textarea:focus {
            border-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(34,211,238,.12);
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.6;
        }

        input::placeholder, textarea::placeholder {
            color: #a3a3a3;
        }

        .message {
            padding: 14px 16px;
            margin-bottom: 22px;
            border-radius: 9px;
            font-size: 14px;
        }

        .success {
            color: #86efac;
            background: rgba(34,197,94,.10);
            border: 1px solid rgba(34,197,94,.3);
        }

        .error {
            color: #fca5a5;
            background: rgba(239,68,68,.10);
            border: 1px solid rgba(239,68,68,.3);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #3a3a3a;
        }

        .save-button {
            padding: 14px 25px;
            border: none;
            border-radius: 9px;
            background: #ffffff;
            color: #171717;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .3s;
        }

        .save-button:hover {
            background: #67e8f9;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(34,211,238,.2);
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #ffffff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #ffffff;
        }

        @media (max-width: 650px) {
            body {
                padding: 22px 12px;
            }

            .profile-card {
                padding: 23px 18px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .page-header h1 {
                font-size: 25px;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .save-button {
                width: 100%;
            }
        }
    </style>
<link rel="stylesheet" href="../assets/css/admin.css?v=1">
</head>

<body>

<div class="profile-wrapper">

    <header class="page-header">
        <h1>Manage My Profile</h1>
        <p>Update your public developer portfolio information.</p>
    </header>

    <main class="profile-card">

        <div class="card-heading">
            <h2>Personal Information</h2>
            <p>Manage the information displayed on your portfolio.</p>
        </div>

        <?php if ($success): ?>
            <div class="message success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="message error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name"
                           name="full_name"
                           placeholder="Enter your full name"
                           value="<?= profileValue($profile, 'full_name') ?>"
                           required>
                </div>

                <div class="form-group">
                    <label for="title">Professional Title</label>
                    <input type="text" id="title"
                           name="title"
                           placeholder="Software Engineer"
                           value="<?= profileValue($profile, 'title') ?>">
                </div>

                <!-- HOME BIOGRAPHY -->
                <div class="form-group full-width">
                    <label for="bio">Home Biography</label>
                    <textarea id="bio" name="bio"
                              placeholder="Write a short introduction for your Home section..."><?= profileValue($profile, 'bio') ?></textarea>
                </div>

                <!-- ABOUT ME CONTENT -->
                <div class="form-group full-width">
                    <label for="about_me">About Me Section</label>
                    <textarea id="about_me" name="about_me"
                              placeholder="Write your detailed About Me introduction..."><?= profileValue($profile, 'about_me') ?></textarea>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email"
                           name="email"
                           placeholder="example@email.com"
                           value="<?= profileValue($profile, 'email') ?>">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone"
                           name="phone"
                           placeholder="Enter phone number"
                           value="<?= profileValue($profile, 'phone') ?>">
                </div>

                <div class="form-group full-width">
                    <label for="location">Location</label>
                    <input type="text" id="location"
                           name="location"
                           placeholder="City, Country"
                           value="<?= profileValue($profile, 'location') ?>">
                </div>

                <div class="form-group full-width">
                    <label for="github_url">GitHub Profile URL</label>
                    <input type="url" id="github_url"
                           name="github_url"
                           placeholder="https://github.com/username"
                           value="<?= profileValue($profile, 'github_url') ?>">
                </div>

                <div class="form-group full-width">
                    <label for="linkedin_url">LinkedIn Profile URL</label>
                    <input type="url" id="linkedin_url"
                           name="linkedin_url"
                           placeholder="https://linkedin.com/in/username"
                           value="<?= profileValue($profile, 'linkedin_url') ?>">
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="save-button">
                    Save Profile Changes
                </button>
            </div>

        </form>

    </main>

    <a href="dashboard.php" class="back-link">
        ← Back to Dashboard
    </a>

</div>

</body>
</html>
