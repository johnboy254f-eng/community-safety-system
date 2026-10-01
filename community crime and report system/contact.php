<?php
require_once __DIR__ . '/includes/db.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-page about-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>

    <header class="topbar">
        <div class="brand">WatchLine</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="index.php#features">Features</a>
            <?php if ($user): ?>
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="about-page-shell">
        <section class="about-hero">
            <p class="eyebrow">Get in touch</p>
            <h1>Connect with the WatchLine team.</h1>
            <p class="lead">
                For questions, partnership opportunities, project support, or safety-related collaboration, we welcome your message. WatchLine is built to foster a stronger relationship between neighbourhood communities and responsive local action.
            </p>
        </section>

        <section class="contact-grid">
            <div class="story-card">
                <h3>Contact information</h3>
                <p><strong>Email:</strong> watchline.project@gmail.com</p>
                <p><strong>Phone:</strong> +254 700 000 000</p>
                <p><strong>Location:</strong> St. Paul’s University, Kenya</p>
            </div>

            <div class="story-card">
                <h3>Project support</h3>
                <p>
                    We welcome feedback, technical enquiries, and collaboration requests from students, local leaders, and community safety partners.
                </p>
            </div>
        </section>

        <section class="contact-panel">
            <div class="story-card contact-form-box">
                <h3>Send a message</h3>
                <form class="contact-form">
                    <label>
                        Full name
                        <input type="text" placeholder="Your name" />
                    </label>
                    <label>
                        Email address
                        <input type="email" placeholder="you@example.com" />
                    </label>
                    <label>
                        Message
                        <textarea rows="5" placeholder="Write your message here..."></textarea>
                    </label>
                    <button type="submit" class="btn btn-primary full-width">Send message</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
