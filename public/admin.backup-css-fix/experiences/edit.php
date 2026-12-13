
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

// Find experience
$stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
$stmt->execute([$id]);

$experience = $stmt->fetch();

if (!$experience) {
    redirect('index.php');
}

// Default form values from database
$company = $experience['company'];
$position = $experience['position'];
$startDate = $experience['start_date'];
$endDate = $experience['end_date'] ?? '';
$description = $experience['description'] ?? '';

// Update experience
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission.';

    } else {

        $company = trim($_POST['company'] ?? '');
        $position = trim($_POST['position'] ?? '');
        $startDate = $_POST['start_date'] ?? '';
        $endDate = $_POST['end_date'] ?? '';
        $description = trim($_POST['description'] ?? '');

        if ($company === '') {
            $error = 'Company name is required.';

        } elseif ($position === '') {
            $error = 'Position is required.';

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

            $sql = "UPDATE experiences
                    SET company = ?,
                        position = ?,
                        start_date = ?,
                        end_date = ?,
                        description = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $company,
                $position,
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

    <title>Edit Experience | DevPortfolio</title>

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
            line-height: 1.6;
        }

        .form-card {
            background: #242424;
            border: 1px solid #3a3a3a;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .section-title {
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 22px;
        }

        .record-info {
            background: rgba(6, 182, 212, 0.07);
            border: 1px solid rgba(6, 182, 212, 0.2);
            border-radius: 8px;
            padding: 14px 16px;
            margin-bottom: 25px;
            color: #94a3b8;
            font-size: 13px;
        }

        .record-info strong {
            color: #ffffff;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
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
            background: #171717;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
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

        input[type="date"] {
            color-scheme: dark;
        }

        input::placeholder,
        textarea::placeholder {
            color: #a3a3a3;
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            line-height: 1.6;
        }

        .help-text {
            display: block;
            margin-top: 7px;
            color: #a3a3a3;
            font-size: 12px;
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
            justify-content: center;
            align-items: center;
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
            border: 1px solid #3a3a3a;
            color: #cbd5e1;
        }

        .btn-secondary:hover {
            background: #3a3a3a;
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

            .full-width {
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
        <h1>Edit Experience</h1>
        <p>Update your employment history, professional experience or internship details.</p>
    </div>

    <div class="form-card">

        <div class="record-info">
            Editing experience record:
            <strong>#<?= e($experience['id']) ?></strong>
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

            <div class="section-title">
                Employment Information
            </div>

            <div class="form-grid">

                <div class="form-group full-width">

                    <label>
                        Company / Organization
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="company"
                        value="<?= e($company) ?>"
                        placeholder="Example: ABC Technology"
                        required
                    >

                </div>

                <div class="form-group full-width">

                    <label>
                        Position / Job Title
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="position"
                        value="<?= e($position) ?>"
                        placeholder="Example: Web Developer Intern"
                        required
                    >

                </div>

                <div class="form-group">

                    <label>
                        Start Date
                        <span class="required">*</span>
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
                        Leave empty if you currently work here.
                    </span>

                </div>

                <div class="form-group full-width">

                    <label>Description</label>

                    <textarea
                        name="description"
                        placeholder="Describe your responsibilities, skills and achievements..."
                    ><?= e($description) ?></textarea>

                    <span class="help-text">
                        Include your main responsibilities and important achievements.
                    </span>

                </div>

            </div>

            <div class="button-group">

                <button type="submit" class="btn btn-primary">
                    Update Experience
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
