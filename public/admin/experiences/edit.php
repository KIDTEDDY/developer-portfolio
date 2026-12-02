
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
</head>

<body>

    <h1>Edit Experience</h1>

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
            <label>Company / Organization</label><br>

            <input
                type="text"
                name="company"
                value="<?= e($experience['company']) ?>"
                required
            >
        </p>

        <p>
            <label>Position</label><br>

            <input
                type="text"
                name="position"
                value="<?= e($experience['position']) ?>"
                required
            >
        </p>

        <p>
            <label>Start Date</label><br>

            <input
                type="date"
                name="start_date"
                value="<?= e($experience['start_date']) ?>"
                required
            >
        </p>

        <p>
            <label>End Date</label><br>

            <input
                type="date"
                name="end_date"
                value="<?= e($experience['end_date'] ?? '') ?>"
            >
        </p>

        <p>
            <label>Description</label><br>

            <textarea
                name="description"
                rows="5"
            ><?= e($experience['description'] ?? '') ?></textarea>
        </p>

        <button type="submit">Update Experience</button>

    </form>

    <p>
        <a href="index.php">Back to Experience</a>
    </p>

</body>

</html>
