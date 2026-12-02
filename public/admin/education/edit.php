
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
</head>

<body>

    <h1>Edit Education</h1>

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
            <label>Institution</label><br>
            <input
                type="text"
                name="institution"
                value="<?= e($education['institution']) ?>"
                required
            >
        </p>

        <p>
            <label>Qualification</label><br>
            <input
                type="text"
                name="qualification"
                value="<?= e($education['qualification']) ?>"
                required
            >
        </p>

        <p>
            <label>Field of Study</label><br>
            <input
                type="text"
                name="field_of_study"
                value="<?= e($education['field_of_study']) ?>"
                required
            >
        </p>

        <p>
            <label>Start Date</label><br>
            <input
                type="date"
                name="start_date"
                value="<?= e($education['start_date']) ?>"
                required
            >
        </p>

        <p>
            <label>End Date</label><br>
            <input
                type="date"
                name="end_date"
                value="<?= e($education['end_date'] ?? '') ?>"
            >
        </p>

        <p>
            <label>Description</label><br>
            <textarea
                name="description"
                rows="5"
            ><?= e($education['description'] ?? '') ?></textarea>
        </p>

        <button type="submit">Update Education</button>

    </form>

    <p>
        <a href="index.php">Back to Education</a>
    </p>

</body>

</html>
