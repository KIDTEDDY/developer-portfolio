
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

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

            $sql = "INSERT INTO certificates
                    (title, issuing_organization, issue_date, certificate_url)
                    VALUES (?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $organization,
                $issueDate !== '' ? $issueDate : null,
                $certificateUrl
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

    <title>Add Certificate | DevPortfolio</title>
</head>

<body>

    <h1>Add New Certificate</h1>

    <p>Enter your certificate information below.</p>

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
            <label>Certificate Title</label><br>

            <input
                type="text"
                name="title"
                placeholder="Example: PHP Programming Certificate"
                required
            >
        </p>

        <p>
            <label>Issuing Organization</label><br>

            <input
                type="text"
                name="issuing_organization"
                placeholder="Example: Coursera"
                required
            >
        </p>

        <p>
            <label>Issue Date</label><br>

            <input
                type="date"
                name="issue_date"
            >
        </p>

        <p>
            <label>Certificate URL</label><br>

            <input
                type="url"
                name="certificate_url"
                placeholder="https://example.com/certificate"
            >
        </p>

        <button type="submit">Save Certificate</button>

    </form>

    <p>
        <a href="index.php">Back to Certificates</a>
    </p>

</body>
</html>
