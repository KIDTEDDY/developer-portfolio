
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$institution = '';
$qualification = '';
$field = '';
$startDate = '';
$endDate = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $institution = trim($_POST['institution'] ?? '');
        $qualification = trim($_POST['qualification'] ?? '');
        $field = trim($_POST['field_of_study'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $description = trim($_POST['description'] ?? '');

        if ($institution === '') {

            $error = 'Institution is required.';

        } elseif ($qualification === '') {

            $error = 'Qualification is required.';

        } elseif ($field === '') {

            $error = 'Field of study is required.';

        } elseif (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate) ||
            !checkdate(
                (int) substr($startDate, 5, 2),
                (int) substr($startDate, 8, 2),
                (int) substr($startDate, 0, 4)
            )
        ) {

            $error = 'Please enter a valid start date.';

        } elseif (
            $endDate !== '' &&
            (
                !preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate) ||
                !checkdate(
                    (int) substr($endDate, 5, 2),
                    (int) substr($endDate, 8, 2),
                    (int) substr($endDate, 0, 4)
                )
            )
        ) {

            $error = 'Please enter a valid end date.';

        } elseif ($endDate !== '' && $endDate < $startDate) {

            $error = 'End date cannot be before start date.';

        } else {

            $sql = "INSERT INTO education
                    (institution, qualification, field_of_study,
                     start_date, end_date, description)
                    VALUES (?, ?, ?, ?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $institution,
                $qualification,
                $field,
                $startDate,
                $endDate !== '' ? $endDate : null,
                $description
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

    <title>Add Education | DevPortfolio</title>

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
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 28px;
            color: #f8fafc;
            margin-bottom: 9px;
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
            font-size: 19px;
            color: #f8fafc;
            margin-bottom: 8px;
        }

        .form-description {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 15px;
            background: #0b1120;
            color: #f8fafc;
            border: 1px solid #334155;
            border-radius: 8px;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        input[type="date"] {
            color-scheme: dark;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        .hint {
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
            margin-top: 25px;
        }

        .save-btn,
        .back-btn {
            display: inline-block;
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            text-align: center;
            transition: 0.2s;
        }

        .save-btn {
            background: #06b6d4;
            color: #082f49;
            flex: 1;
        }

        .save-btn:hover {
            background: #22d3ee;
            transform: translateY(-2px);
        }

        .back-btn {
            background: #263449;
            color: #cbd5e1;
        }

        .back-btn:hover {
            background: #334155;
            color: white;
        }

        .footer-note {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 20px;
        }

        @media (max-width: 650px) {

            body {
                padding: 25px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-actions {
                flex-direction: column;
            }

            .save-btn,
            .back-btn {
                width: 100%;
            }

        }

    </style>

    <link rel="stylesheet" href="../assets/css/admin.css?v=2">
</head>

<body>

<div class="container">

    <div class="header">

        <h1>Add Education</h1>

        <p>
            Add your academic background, qualifications and educational achievements.
        </p>

    </div>

    <div class="form-card">

        <h2 class="form-title">Academic Information</h2>

        <p class="form-description">
            Complete the form below to add an education record to your portfolio.
        </p>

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

            <div class="form-grid">

                <div class="form-group full-width">

                    <label for="institution">
                        Institution Name
                    </label>

                    <input
                        type="text"
                        id="institution"
                        name="institution"
                        placeholder="Example: Injibara University"
                        value="<?= e($institution) ?>"
                        required
                    >

                    <p class="hint">
                        Enter the name of your university, college or school.
                    </p>

                </div>

                <div class="form-group">

                    <label for="qualification">
                        Qualification
                    </label>

                    <input
                        type="text"
                        id="qualification"
                        name="qualification"
                        placeholder="Example: Bachelor's Degree"
                        value="<?= e($qualification) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="field_of_study">
                        Field of Study
                    </label>

                    <input
                        type="text"
                        id="field_of_study"
                        name="field_of_study"
                        placeholder="Example: Software Engineering"
                        value="<?= e($field) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="start_date">
                        Start Date
                    </label>

                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="<?= e($startDate) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="end_date">
                        End Date (Optional)
                    </label>

                    <input
                        type="date"
                        id="end_date"
                        name="end_date"
                        value="<?= e($endDate) ?>"
                    >

                    <p class="hint">
                        Leave empty if you are currently studying.
                    </p>

                </div>

                <div class="form-group full-width">

                    <label for="description">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe your academic experience, achievements or activities..."
                    ><?= e($description) ?></textarea>

                    <p class="hint">
                        Add relevant academic achievements or other details.
                    </p>

                </div>

            </div>

            <div class="form-actions">

                <button type="submit" class="save-btn">
                    Save Education
                </button>

                <a href="index.php" class="back-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

    <p class="footer-note">
        DevPortfolio Admin Panel · Education Management
    </p>

</div>

</body>
</html>
