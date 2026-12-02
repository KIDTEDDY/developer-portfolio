
<?php

require_once __DIR__ . '/../../app/middleware/auth.php';
require_once __DIR__ . '/../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$success = '';
$error = '';

// Get existing profile
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid form submission.';
    } else {

        $fullName = trim($_POST['full_name'] ?? '');
        $title = trim($_POST['title'] ?? '');
        $bio = trim($_POST['bio'] ?? '');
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
                    email = ?,
                    phone = ?,
                    location = ?,
                    github_url = ?,
                    linkedin_url = ?
                    WHERE id = ?";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $fullName, $title, $bio, $email,
                    $phone, $location, $github, $linkedin,
                    $profile['id']
                ]);

            } else {
                $sql = "INSERT INTO profile
                    (full_name, title, bio, email, phone,
                     location, github_url, linkedin_url)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $fullName, $title, $bio, $email,
                    $phone, $location, $github, $linkedin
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
</head>
<body>

<h1>Manage My Profile</h1>

<p>Update your public portfolio information.</p>

<?php if ($success): ?>
    <p style="color: green;"><?= e($success) ?></p>
<?php endif; ?>

<?php if ($error): ?>
    <p style="color: red;"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="csrf_token"
           value="<?= e(csrfToken()) ?>">

    <p>
        <label>Full Name</label><br>
        <input type="text" name="full_name"
               value="<?= profileValue($profile, 'full_name') ?>"
               required>
    </p>

    <p>
        <label>Professional Title</label><br>
        <input type="text" name="title"
               value="<?= profileValue($profile, 'title') ?>">
    </p>

    <p>
        <label>Biography</label><br>
        <textarea name="bio" rows="5"><?= profileValue($profile, 'bio') ?></textarea>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email"
               value="<?= profileValue($profile, 'email') ?>">
    </p>

    <p>
        <label>Phone</label><br>
        <input type="text" name="phone"
               value="<?= profileValue($profile, 'phone') ?>">
    </p>

    <p>
        <label>Location</label><br>
        <input type="text" name="location"
               value="<?= profileValue($profile, 'location') ?>">
    </p>

    <p>
        <label>GitHub URL</label><br>
        <input type="url" name="github_url"
               value="<?= profileValue($profile, 'github_url') ?>">
    </p>

    <p>
        <label>LinkedIn URL</label><br>
        <input type="url" name="linkedin_url"
               value="<?= profileValue($profile, 'linkedin_url') ?>">
    </p>

    <button type="submit">Save Profile</button>

</form>

<p><a href="dashboard.php">Back to Dashboard</a></p>

</body>
</html>
