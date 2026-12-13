
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    redirect('index.php');
}

// Find the skill
$stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
$stmt->execute([$id]);

$skill = $stmt->fetch();

if (!$skill) {
    redirect('index.php');
}

$error = '';

$name = $skill['name'];
$category = $skill['category'];
$proficiency = (int) $skill['proficiency'];

$categories = [
    'Frontend',
    'Backend',
    'Database',
    'Programming Language',
    'Tools',
    'Other'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission. Please try again.';

    } else {

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $rawProficiency = $_POST['proficiency'] ?? null;

        $proficiency = filter_var(
            $rawProficiency,
            FILTER_VALIDATE_INT
        );

        if ($name === '') {

            $error = 'Skill name is required.';

        } elseif (!in_array($category, $categories, true)) {

            $error = 'Please select a valid category.';

        } elseif (
            $proficiency === false ||
            $proficiency < 0 ||
            $proficiency > 100
        ) {

            $error = 'Proficiency must be between 0 and 100.';

        } else {

            $sql = "UPDATE skills
                    SET name = ?, category = ?, proficiency = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $name,
                $category,
                $proficiency,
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

    <title>Edit Skill | DevPortfolio</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Inter, Arial, sans-serif;
            background: #171717;
            color: #e5e7eb;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #f8fafc;
            font-size: 28px;
            margin-bottom: 9px;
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
        }

        .form-title {
            color: #f8fafc;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .form-description {
            color: #94a3b8;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .skill-id {
            display: inline-block;
            background: rgba(6, 182, 212, 0.1);
            color: #67e8f9;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 23px;
        }

        label {
            display: block;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        input,
        select {
            width: 100%;
            padding: 13px 15px;
            background: #171717;
            color: #f8fafc;
            border: 1px solid #3a3a3a;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        select option {
            background: #242424;
            color: white;
        }

        .hint {
            color: #a3a3a3;
            font-size: 12px;
            margin-top: 8px;
        }

        .range-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .range-header label {
            margin-bottom: 0;
        }

        .range-value {
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
        }

        input[type="range"] {
            padding: 0;
            accent-color: #ffffff;
            cursor: pointer;
            border: none;
            box-shadow: none;
        }

        .range-labels {
            display: flex;
            justify-content: space-between;
            color: #a3a3a3;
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

        .update-btn,
        .back-btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: 0.2s;
            text-align: center;
        }

        .update-btn {
            background: #ffffff;
            color: #082f49;
            flex: 1;
        }

        .update-btn:hover {
            background: #ffffff;
            transform: translateY(-2px);
        }

        .back-btn {
            background: #3a3a3a;
            color: #cbd5e1;
        }

        .back-btn:hover {
            background: #3a3a3a;
            color: white;
        }

        .footer-note {
            color: #a3a3a3;
            text-align: center;
            font-size: 12px;
            margin-top: 20px;
        }

        @media (max-width: 600px) {

            body {
                padding: 25px 14px;
            }

            .header h1 {
                font-size: 23px;
            }

            .form-card {
                padding: 22px 17px;
            }

            .form-actions {
                flex-direction: column;
            }

            .update-btn,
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
        <h1>Edit Skill</h1>
        <p>Update your programming skill information.</p>
    </div>

    <div class="form-card">

        <span class="skill-id">
            Editing Skill #<?= e($skill['id']) ?>
        </span>

        <h2 class="form-title">Skill Information</h2>

        <p class="form-description">
            Modify the fields below and save your changes.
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

            <div class="form-group">

                <label for="name">Skill Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= e($name) ?>"
                    maxlength="100"
                    required
                >

                <p class="hint">
                    Enter the technology or programming skill name.
                </p>

            </div>

            <div class="form-group">

                <label for="category">Skill Category</label>

                <select id="category" name="category" required>

                    <?php foreach ($categories as $item): ?>

                        <option
                            value="<?= e($item) ?>"
                            <?= $category === $item ? 'selected' : '' ?>
                        >
                            <?= e($item) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="form-group">

                <div class="range-header">

                    <label for="proficiency">
                        Proficiency Level
                    </label>

                    <span class="range-value">
                        <span id="rangeValue"><?= e($proficiency) ?></span>%
                    </span>

                </div>

                <input
                    type="range"
                    id="proficiency"
                    name="proficiency"
                    min="0"
                    max="100"
                    value="<?= e($proficiency) ?>"
                    oninput="document.getElementById('rangeValue').textContent = this.value"
                >

                <div class="range-labels">
                    <span>Beginner (0%)</span>
                    <span>Expert (100%)</span>
                </div>

            </div>

            <div class="form-actions">

                <button type="submit" class="update-btn">
                    Update Skill
                </button>

                <a href="index.php" class="back-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

    <p class="footer-note">
        DevPortfolio Admin Panel · Skills Management
    </p>

</div>

</body>
</html>
