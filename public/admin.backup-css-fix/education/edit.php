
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

// Find education record
$stmt = $pdo->prepare("SELECT * FROM education WHERE id = ?");
$stmt->execute([$id]);

$education = $stmt->fetch();

if (!$education) {
    redirect('index.php');
}

// Default form values from database
$institution = $education['institution'];
$qualification = $education['qualification'];
$field = $education['field_of_study'];
$startDate = $education['start_date'];
$endDate = $education['end_date'] ?? '';
$description = $education['description'] ?? '';

// Update education record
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

            $sql = "UPDATE education
                    SET institution = ?,
                        qualification = ?,
                        field_of_study = ?,
                        start_date = ?,
                        end_date = ?,
                        description = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $institution,
                $qualification,
                $field,
                $startDate,
                $endDate !== '' ? $endDate : null,
                $description,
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

    <title>Edit Education | DevPortfolio</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #171717;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 30px;
            color: #f8fafc;
            margin-bottom: 10px;
        }

        .header p {
            color: #94a3b8;
            font-size: 14px;
        }

        .form-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .form-section-title {
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
        }

        .required {
            color: #ffffff;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            background: #171717;
            color: #f8fafc;
            font-size: 14px;
            outline: none;
            transition: 0.2s;
        }

        input:focus,
        textarea:focus {
            border-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.12);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a3a3a3;
        }

        input[type="date"] {
            color-scheme: dark;
        }

        textarea {
            resize: vertical;
            min-height: 130px;
            line-height: 1.6;
        }

        .help-text {
            display: block;
            color: #a3a3a3;
            font-size: 12px;
            margin-top: 7px;
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fca5a5;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 22px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .btn-primary {
            background: #ffffff;
            color: #082f49;
        }

        .btn-primary:hover {
            background: #ffffff;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #3a3a3a;
        }

        .btn-secondary:hover {
            background: #3a3a3a;
        }

        .record-info {
            background: rgba(6, 182, 212, 0.07);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: 8px;
            padding: 13px 15px;
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .record-info strong {
            color: #ffffff;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .form-card {
                padding: 20px 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group.full-width {
                grid-column: auto;
            }

            .header h1 {
                font-size: 24px;
            }

            .button-group {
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
        <h1>Edit Education</h1>
        <p>Update your academic background and educational information.</p>
    </div>

    <div class="form-card">

        <div class="record-info">
            Editing education record:
            <strong>#<?= e($education['id']) ?></strong>
        </div>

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

            <div class="form-section-title">
                Academic Information
            </div>

            <div class="form-grid">

                <div class="form-group full-width">
                    <label>
                        Institution <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="institution"
                        value="<?= e($institution) ?>"
                        placeholder="e.g. Injibara University"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>
                        Qualification <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="qualification"
                        value="<?= e($qualification) ?>"
                        placeholder="e.g. Bachelor's Degree"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>
                        Field of Study <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="field_of_study"
                        value="<?= e($field) ?>"
                        placeholder="e.g. Software Engineering"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>
                        Start Date <span class="required">*</span>
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        value="<?= e($startDate) ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>End Date</label>

                    <input
                        type="date"
                        name="end_date"
                        value="<?= e($endDate) ?>"
                    >

                    <span class="help-text">
                        Leave empty if you are currently studying.
                    </span>
                </div>

                <div class="form-group full-width">
                    <label>Description</label>

                    <textarea
                        name="description"
                        placeholder="Write additional information about your education..."
                    ><?= e($description) ?></textarea>
                </div>

            </div>

            <div class="button-group">

                <button type="submit" class="btn btn-primary">
                    Update Education
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>
