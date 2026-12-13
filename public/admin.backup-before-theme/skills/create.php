
<?php

require_once __DIR__ . '/../../../app/middleware/auth.php';
require_once __DIR__ . '/../../../app/config/database.php';

requireLogin();

$database = new Database();
$pdo = $database->connect();

$error = '';

$name = '';
$category = '';
$proficiency = 70;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $error = 'Invalid form submission. Please try again.';

    } else {

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $proficiency = (int) ($_POST['proficiency'] ?? 0);

        if ($name === '') {

            $error = 'Skill name is required.';

        } elseif (!in_array($category, [
            'Frontend',
            'Backend',
            'Database',
            'Programming Language',
            'Tools',
            'Other'
        ], true)) {

            $error = 'Please select a valid category.';

        } elseif ($proficiency < 0 || $proficiency > 100) {

            $error = 'Proficiency must be between 0 and 100.';

        } else {

            $sql = "INSERT INTO skills (name, category, proficiency)
                    VALUES (?, ?, ?)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $name,
                $category,
                $proficiency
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

    <title>Add Skill | DevPortfolio</title>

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
            max-width: 750px;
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
            font-size: 13px;
            color: #94a3b8;
            margin-bottom: 28px;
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
            background: #0b1120;
            color: #f8fafc;
            border: 1px solid #334155;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus,
        select:focus {
            border-color: #06b6d4;
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
        }

        select option {
            background: #111827;
            color: white;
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
            color: #22d3ee;
            font-weight: 700;
            font-size: 14px;
        }

        input[type="range"] {
            padding: 0;
            accent-color: #06b6d4;
            cursor: pointer;
            border: none;
            box-shadow: none;
        }

        .range-labels {
            display: flex;
            justify-content: space-between;
            color: #64748b;
            font-size: 12px;
            margin-top: 8px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
            flex-wrap: wrap;
        }

        .save-btn,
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
            margin-top: 20px;
            color: #64748b;
            font-size: 12px;
            text-align: center;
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
        <h1>Add New Skill</h1>
        <p>Add a programming language, framework, database or development tool to your portfolio.</p>
    </div>

    <div class="form-card">

        <h2 class="form-title">Skill Information</h2>

        <p class="form-description">
            Complete the information below to add a new skill.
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
                    placeholder="Example: PHP, Java, JavaScript"
                    value="<?= e($name) ?>"
                    maxlength="100"
                    required
                >

                <p class="hint">
                    Enter the name of the technology or skill.
                </p>

            </div>

            <div class="form-group">

                <label for="category">Skill Category</label>

                <select id="category" name="category" required>

                    <option value="">Select Category</option>

                    <?php
                    $categories = [
                        'Frontend',
                        'Backend',
                        'Database',
                        'Programming Language',
                        'Tools',
                        'Other'
                    ];
                    ?>

                    <?php foreach ($categories as $item): ?>

                        <option
                            value="<?= e($item) ?>"
                            <?= $category === $item ? 'selected' : '' ?>
                        >
                            <?= e($item) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <p class="hint">
                    Choose the category that best describes this skill.
                </p>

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

                <button type="submit" class="save-btn">
                    Save Skill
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
