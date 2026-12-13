
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$title = '';
$organization = '';
$issueDate = '';
$certificateUrl = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $title = trim($_POST['title'] ?? '');
        $organization = trim($_POST['issuing_organization'] ?? '');
        $issueDate = trim($_POST['issue_date'] ?? '');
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

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #0b1120;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            color: #f9fafb;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.6;
        }

        .form-card {
            background: #111827;
            border: 1px solid #263449;
            border-radius: 14px;
            padding: 30px;
        }

        .form-title {
            font-size: 20px;
            color: #22d3ee;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 600;
        }

        .required {
            color: #f87171;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            background: #0b1120;
            color: #f9fafb;
            border: 1px solid #334155;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
        }

        input::placeholder {
            color: #64748b;
        }

        input[type="date"] {
            color-scheme: dark;
        }

        .help-text {
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.2s;
            text-align: center;
        }

        .btn-save {
            background: #06b6d4;
            color: #082f49;
        }

        .btn-save:hover {
            background: #22d3ee;
        }

        .btn-cancel {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
        }

        .btn-cancel:hover {
            background: #334155;
            color: white;
        }

        @media (max-width: 550px) {
            body {
                padding: 20px 12px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .header h1 {
                font-size: 23px;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

    <div class="container">

        <div class="header">

            <h1>Add New Certificate</h1>

            <p>
                Add your professional certificates, achievements,
                and credentials to your portfolio.
            </p>

        </div>

        <div class="form-card">

            <h2 class="form-title">Certificate Information</h2>

            <?php if ($error): ?>

                <div class="error-message">
                    <?= e($error) ?>
                </div>

            <?php endif; ?>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="form-group">

                    <label for="title">
                        Certificate Title <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        placeholder="Example: PHP Programming Certificate"
                        value="<?= e($title) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="issuing_organization">
                        Issuing Organization <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        id="issuing_organization"
                        name="issuing_organization"
                        placeholder="Example: Coursera, Udemy, Google"
                        value="<?= e($organization) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="issue_date">
                        Issue Date
                    </label>

                    <input
                        type="date"
                        id="issue_date"
                        name="issue_date"
                        value="<?= e($issueDate) ?>"
                    >

                    <p class="help-text">
                        Select the date when you received this certificate.
                    </p>

                </div>

                <div class="form-group">

                    <label for="certificate_url">
                        Certificate URL
                    </label>

                    <input
                        type="url"
                        id="certificate_url"
                        name="certificate_url"
                        placeholder="https://example.com/certificate"
                        value="<?= e($certificateUrl) ?>"
                    >

                    <p class="help-text">
                        Add a public verification link if your certificate has one.
                    </p>

                </div>

                <div class="form-actions">

                    <button type="submit" class="btn btn-save">
                        Save Certificate
                    </button>

                    <a href="index.php" class="btn btn-cancel">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>
</html>
