<?php

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/functions.php';

// Connect to database
$database = new Database();
$pdo = $database->connect();

// Display success message once
$contactSuccess = $_SESSION['contact_success'] ?? '';
unset($_SESSION['contact_success']);

$contactError = '';

// Process contact form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {

        $contactError = 'Invalid form submission. Please try again.';

    } else {

        $visitorName = trim($_POST['name'] ?? '');
        $visitorEmail = trim($_POST['email'] ?? '');
        $visitorSubject = trim($_POST['subject'] ?? '');
        $visitorMessage = trim($_POST['message'] ?? '');

        if (
            $visitorName === '' ||
            $visitorEmail === '' ||
            $visitorSubject === '' ||
            $visitorMessage === ''
        ) {

            $contactError = 'All fields are required.';

        } elseif (!filter_var($visitorEmail, FILTER_VALIDATE_EMAIL)) {

            $contactError = 'Please enter a valid email address.';

        } else {

            try {

                $stmt = $pdo->prepare(
                    "INSERT INTO messages
                    (name, email, subject, message, is_read)
                    VALUES (?, ?, ?, ?, 0)"
                );

                $stmt->execute([
                    $visitorName,
                    $visitorEmail,
                    $visitorSubject,
                    $visitorMessage
                ]);

                // Store success message in session
                $_SESSION['contact_success'] =
                    'Your message has been sent successfully!';

                // Redirect to homepage
                header('Location: /#contact');
                exit;

            } catch (PDOException $e) {

                error_log('Contact form error: ' . $e->getMessage());

                $contactError = 'Unable to send your message. Please try again.';
            }
        }
    }
}

// Get profile information
$stmt = $pdo->query("SELECT * FROM profile LIMIT 1");
$profile = $stmt->fetch();

// Default profile information
$name = $profile['full_name'] ?? 'Your Name';
$title = $profile['title'] ?? 'Software Engineer';
$bio = $profile['bio'] ?? 'I build modern web applications and digital experiences.';

// Get skills
$stmt = $pdo->query(
    "SELECT * FROM skills ORDER BY id DESC LIMIT 6"
);
$skills = $stmt->fetchAll();

// Get featured projects
$stmt = $pdo->query(
    "SELECT * FROM projects WHERE featured = 1 ORDER BY id DESC LIMIT 3"
);
$projects = $stmt->fetchAll();

// Get education records
$stmt = $pdo->query(
    "SELECT * FROM education ORDER BY start_date DESC"
);
$education = $stmt->fetchAll();

// Get experience records
$stmt = $pdo->query(
    "SELECT * FROM experiences ORDER BY start_date DESC"
);
$experiences = $stmt->fetchAll();

// Get certificate records
$stmt = $pdo->query(
    "SELECT * FROM certificates ORDER BY issue_date DESC"
);
$certificates = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($name) ?> | Developer Portfolio</title>

    <link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.16.0/devicon.min.css">

</head>

<body>

<!-- NAVIGATION -->

<header>

    <div class="container navbar">

<a href="#home" class="logo">
TEWODROS Y.
</a>
        <nav>

            <ul class="nav-links">

                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#education">Education</a></li>
                <li><a href="#experience">Experience</a></li>
                <li><a href="#certificates">Certificates</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>

            </ul>

        </nav>

    </div>

</header>

<main>

 
<!-- HERO SECTION -->

<section class="hero" id="home">

    <div class="container hero-layout">

        <div class="hero-content">

            <p class="hero-subtitle">
    		SOFTWARE ENGINEERING STUDENT | ASPIRING SOFTWARE ENGINEER
	   </p>

            <h1>
                Hi, I'm <span><?= e($name) ?></span>
            </h1>

            <h2 class="hero-role">
    <span id="typing-text"></span>
    <span class="typing-cursor">|</span>
	   </h2>

            <p class="hero-description">
                <?= e($bio) ?>
            </p>

            
<a href="#projects" class="btn">View My Work</a>

<a href="#contact" class="btn btn-outline">Contact Me</a>

<a href="assets/docs/my-cv.pdf"
   class="btn"
   download="Tewodros_Yirga_Azage_CV.pdf">
    <i class="fas fa-download"></i> Download My CV
</a>

	
<div class="social-links">

    <!-- GitHub Icon -->
    <a href="<?= e($profile['github_url'] ?? 'https://github.com/KIDTEDDY') ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="GitHub"
       title="GitHub">

        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path fill="currentColor"
            d="M12 .5A12 12 0 0 0 8.2 23.9c.6.1.8-.3.8-.6v-2.1c-3.3.7-4-1.4-4-1.4-.5-1.3-1.3-1.6-1.3-1.6-1.1-.8.1-.8.1-.8 1.2.1 1.8 1.2 1.8 1.2 1.1 1.8 2.8 1.3 3.5 1 .1-.8.4-1.3.7-1.6-2.7-.3-5.5-1.4-5.5-6A4.7 4.7 0 0 1 5.5 8.7c-.1-.3-.6-1.5.1-3.1 0 0 1-.3 3.3 1.2a11.4 11.4 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.7 1.6.2 2.8.1 3.1a4.7 4.7 0 0 1 1.2 3.3c0 4.6-2.8 5.6-5.5 5.9.4.4.8 1 .8 2v3c0 .3.2.7.8.6A12 12 0 0 0 12 .5Z"/>
        </svg>
    </a>

    <!-- LinkedIn Icon -->
    <a href="<?= e($profile['linkedin_url'] ?? 'https://www.linkedin.com/in/tewodros-yirga-816976453') ?>"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="LinkedIn"
       title="LinkedIn">

        <svg viewBox="0 0 24 24" aria-hidden="true">
            <path fill="currentColor"
            d="M20.45 2H3.55C2.7 2 2 2.7 2 3.55v16.9c0 .85.7 1.55 1.55 1.55h16.9c.85 0 1.55-.7 1.55-1.55V3.55C22 2.7 21.3 2 20.45 2ZM8 19H5V9h3v10ZM6.5 7.7A1.75 1.75 0 1 1 6.5 4.2a1.75 1.75 0 0 1 0 3.5ZM19 19h-3v-4.9c0-1.2 0-2.7-1.7-2.7s-2 1.3-2 2.6V19h-3V9h2.9v1.4h.1c.4-.8 1.4-1.6 2.9-1.6 3.1 0 3.8 2 3.8 4.6V19Z"/>
        </svg>
    </a>

</div>



        </div>

        <div class="hero-image">

            <img
                src="assets/images/profile.webp"
                alt="My Profile Picture"
            >

        </div>

    </div>

</section>

    <!-- ABOUT SECTION -->
<section id="about">

    <div class="container">

        <h2 class="section-title">About Me</h2>

        <p class="section-description">
            <?= nl2br(e(
                $profile['about_me']
                ?? 'Welcome to my portfolio. I am passionate about technology and software development.'
            )) ?>
        </p>

    </div>

</section>


<!-- SKILLS SECTION -->
<section id="skills">
    <div class="container">
        <h2 class="section-title">My Technical Skills</h2>

        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
                <?php
                    $percentage = max(0, min(100, (int)($skill['proficiency'] ?? 0)));
                    $skillName = strtolower(trim($skill['name']));

                    $icons = [
                        'php' => ['devicon-php-plain', 'PHP'],
                        'java' => ['devicon-java-plain', 'Java'],
                        'mysql' => ['devicon-mysql-plain', 'MySQL'],
                        'html' => ['devicon-html5-plain', 'HTML5'],
                        'html & css' => ['devicon-html5-plain', 'HTML5'],
                        'css' => ['devicon-css3-plain', 'CSS3'],
                        'javascript' => ['devicon-javascript-plain', 'JavaScript'],
                        'python' => ['devicon-python-plain', 'Python'],
                        'git' => ['devicon-git-plain', 'Git'],
                        'github' => ['devicon-github-original', 'GitHub'],
                        'git & github' => ['devicon-git-plain', 'Git']
                    ];

                    $icon = $icons[$skillName] ?? ['devicon-devicon-plain', 'Technology'];
                ?>

                <div class="card skill-card">
                    <div class="skill-logo">
                        <i class="<?= e($icon[0]) ?>"></i>
                    </div>

                    <h3><?= e($skill['name']) ?></h3>

                    <span class="skill-percentage">
                        <?= $percentage ?>%
                    </span>

                    <div class="skill-progress">
                        <div class="skill-progress-fill"
                             style="width: <?= $percentage ?>%;">
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($skills)): ?>
                <p>Skills will be added soon.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

    <!-- EDUCATION SECTION -->

    <section id="education">

        <div class="container">

            <h2 class="section-title">My Education</h2>

            <div class="skills-grid">

                <?php foreach ($education as $educationItem): ?>

                    <div class="card">

                        <h3>
                            <?= e($educationItem['qualification']) ?>
                        </h3>

                        <h4>
                            <?= e($educationItem['institution']) ?>
                        </h4>

                        <p>
                            <?= e($educationItem['field_of_study'] ?? '') ?>
                        </p>

                        <p>

                            <?= e(formatDate($educationItem['start_date'])) ?>

                            -

                            <?php if (!empty($educationItem['end_date'])): ?>

                                <?= e(formatDate($educationItem['end_date'])) ?>

                            <?php else: ?>

                                Present

                            <?php endif; ?>

                        </p>

                        <?php if (!empty($educationItem['description'])): ?>

                            <p>
                                <?= e($educationItem['description']) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($education)): ?>

                    <p>Education information will be added soon.</p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- EXPERIENCE SECTION -->

    <section id="experience">

        <div class="container">

            <h2 class="section-title">My Experience</h2>

            <div class="skills-grid">

                <?php foreach ($experiences as $experience): ?>

                    <div class="card">

                        <h3>
                            <?= e($experience['position']) ?>
                        </h3>

                        <h4>
                            <?= e($experience['company']) ?>
                        </h4>

                        <p>

                            <?= e(formatDate($experience['start_date'])) ?>

                            -

                            <?php if (!empty($experience['end_date'])): ?>

                                <?= e(formatDate($experience['end_date'])) ?>

                            <?php else: ?>

                                Present

                            <?php endif; ?>

                        </p>

                        <?php if (!empty($experience['description'])): ?>

                            <p>
                                <?= e($experience['description']) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($experiences)): ?>

                    <p>Experience information will be added soon.</p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- CERTIFICATES SECTION -->

    <section id="certificates">

        <div class="container">

            <h2 class="section-title">My Certificates</h2>

            <div class="skills-grid">

                <?php foreach ($certificates as $certificate): ?>

                    <div class="card">

                        <h3>
                            <?= e($certificate['title']) ?>
                        </h3>

                        <h4>
                            <?= e($certificate['issuing_organization']) ?>
                        </h4>

                        <p>
                            Issued:
                            <?= e(formatDate($certificate['issue_date'])) ?>
                        </p>

                        <?php if (!empty($certificate['certificate_url'])): ?>

                            <a
                                href="<?= e($certificate['certificate_url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                View Certificate
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($certificates)): ?>

                    <p>Certificates will be added soon.</p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- PROJECTS SECTION -->

    <section id="projects">

        <div class="container">

            <h2 class="section-title">Featured Projects</h2>

            <div class="projects-grid">

                <?php foreach ($projects as $project): ?>

                    <div class="card">

                        <?php if (!empty($project['image'])): ?>

                            <img
                                src="uploads/projects/<?= e($project['image']) ?>"
                                alt="<?= e($project['title']) ?>"
                                style="width:100%; height:200px; object-fit:cover; border-radius:10px; margin-bottom:15px;"
                            >

                        <?php endif; ?>

                        <h3>
                            <?= e($project['title']) ?>
                        </h3>

                        <p>
                            <?= e($project['description']) ?>
                        </p>

                        <?php if (!empty($project['project_url'])): ?>

                            <a
                                href="<?= e($project['project_url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Live Demo
                            </a>

                        <?php endif; ?>

                        <?php if (!empty($project['github_url'])): ?>

                            <a
                                href="<?= e($project['github_url']) ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                GitHub
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

                <?php if (empty($projects)): ?>

                    <p>Projects will be added soon.</p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- CONTACT SECTION -->

    <section id="contact">

        <div class="container">

            <h2 class="section-title">Let's Work Together</h2>

            <p class="section-description">
                Have a project or idea? I'd love to hear from you.
            </p>

            <!-- SUCCESS MESSAGE -->

            <?php if (!empty($contactSuccess)): ?>

                <p style="color:green; text-align:center; margin:20px 0;">
                    <?= e($contactSuccess) ?>
                </p>

            <?php endif; ?>

            <!-- ERROR MESSAGE -->

            <?php if (!empty($contactError)): ?>

                <p style="color:red; text-align:center; margin:20px 0;">
                    <?= e($contactError) ?>
                </p>

            <?php endif; ?>

            <!-- CONTACT FORM -->

            <form method="POST" action="#contact">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <p>

                    <label for="name">Your Name</label><br>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Enter your name"
                        maxlength="100"
                        required
                    >

                </p>

                <p>

                    <label for="email">Your Email</label><br>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        maxlength="150"
                        required
                    >

                </p>

                <p>

                    <label for="subject">Subject</label><br>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        placeholder="Enter message subject"
                        maxlength="200"
                        required
                    >

                </p>

                <p>

                    <label for="message">Your Message</label><br>

                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Write your message here..."
                        required
                    ></textarea>

                </p>

                <button
                    type="submit"
                    name="send_message"
                    class="btn"
                >
                    Send Message
                </button>

            </form>

        </div>

    </section>

</main>

<!-- FOOTER -->

<footer>

    <div class="container">

        <p>
            &copy; <?= date('Y') ?> <?= e($name) ?>.
            All rights reserved.
        </p>

    </div>

</footer>

</body>
<script>
const roles = <?= json_encode(
    array_values(array_unique(array_filter([
        $title,
        'Web Developer',
        'Backend Developer',
        'Software Engineer',
        'Technology Enthusiast',
        'AI Enthusiast'
    ]))),
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
) ?>;

const typingElement = document.getElementById('typing-text');

let roleIndex = 0;
let charIndex = 0;
let deleting = false;

function typeEffect() {

    const currentRole = roles[roleIndex];

    if (deleting) {
        charIndex--;
    } else {
        charIndex++;
    }

    typingElement.textContent =
        currentRole.substring(0, charIndex);

    let speed = deleting ? 45 : 85;

    if (!deleting && charIndex === currentRole.length) {
        deleting = true;
        speed = 1600;
    }

    else if (deleting && charIndex === 0) {
        deleting = false;
        roleIndex = (roleIndex + 1) % roles.length;
        speed = 400;
    }

    setTimeout(typeEffect, speed);
}

if (roles.length > 0 && typingElement) {
    typeEffect();
}
</script>
</html>
