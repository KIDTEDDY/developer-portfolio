
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php');
}

// Find certificate
$stmt = $pdo->prepare("SELECT * FROM certificates WHERE id = ?");
$stmt->execute([$id]);

$certificate = $stmt->fetch();

if (!$certificate) {
    redirect('index.php');
}

// Update certificate
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $title = trim($_POST['title'] ?? '');
        $organization = trim($_POST['issuing_organization'] ?? '');
        $issueDate = $_POST['issue_date'] ?? '';
        $certificateUrl = trim($_POST['certificate_url'] ?? '');

        if ($title === '') {
            $error = 'Certificate title is required.';

        } elseif ($organization === '') {
            $error = 'Issuing organization is required.';

        } elseif (
            $issueDate !== '' &&
            (
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $issueDate) ||
                !checkdate(
                    (int) substr($issueDate, 5, 2),
                    (int) substr($issueDate, 8, 2),
                    (int) substr($issueDate, 0, 4)
                )
            )
        ) {
            $error = 'Please enter a valid issue date.';

        } elseif (
            $certificateUrl !== '' &&
            !filter_var($certificateUrl, FILTER_VALIDATE_URL)
        ) {
            $error = 'Please enter a valid certificate URL.';

        } else {

            $sql = "UPDATE certificates
                    SET title = ?,
                        issuing_organization = ?,
                        issue_date = ?,
                        certificate_url = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $organization,
                $issueDate !== '' ? $issueDate : null,
                $certificateUrl,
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
    <title>Edit Certificate | DevPortfolio</title>
</head>

<body>

    <h1>Edit Certificate</h1>

    <?php if ($error): ?>
        <p style="color:red;"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrfToken()) ?>"
        >

        <p>
            <label>Certificate Title</label><br>
            <input
                type="text"
                name="title"
                value="<?= e($certificate['title']) ?>"
                required
            >
        </p>

        <p>
            <label>Issuing Organization</label><br>
            <input
                type="text"
                name="issuing_organization"
                value="<?= e($certificate['issuing_organization']) ?>"
                required
            >
        </p>

        <p>
            <label>Issue Date</label><br>
            <input
                type="date"
                name="issue_date"
                value="<?= e($certificate['issue_date'] ?? '') ?>"
            >
        </p>

        <p>
            <label>Certificate URL</label><br>
            <input
                type="url"
                name="certificate_url"
                value="<?= e($certificate['certificate_url'] ?? '') ?>"
            >
        </p>

        <button type="submit">Update Certificate</button>

    </form>

    <p><a href="index.php">Back to Certificates</a></p>

</body>
</html>
