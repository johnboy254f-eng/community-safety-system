<?php
require_once __DIR__ . '/includes/db.php';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About | WatchLine</title>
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
            <div>
                <p class="eyebrow">Why WatchLine exists</p>
                <h1>Building safer neighbourhoods through community awareness.</h1>
                <p class="lead">
                    WatchLine is designed to help residents report crimes, share safety concerns, and stay connected to what is happening in their local communities. By making reporting easier and more visible, the platform strengthens trust, improves response awareness, and supports faster action when incidents occur.
                </p>
                <div class="cta-row">
                    <a href="register.php" class="btn btn-primary">Join the community</a>
                    <a href="index.php#features" class="btn btn-secondary">Explore features</a>
                </div>
            </div>
        </section>

        <section class="about-grid">
            <article class="story-card">
                <h3>Our mission</h3>
                <p>
                    To create a local safety reporting system that helps communities respond quickly, stay informed, and report incidents without fear or delay.
                </p>
            </article>

            <article class="story-card">
                <h3>Project goal</h3>
                <p>
                    To support St. Paul’s University’s practical study on digital safety solutions for neighbourhood crime prevention and public awareness.
                </p>
            </article>

            <article class="story-card">
                <h3>Community impact</h3>
                <p>
                    Residents can log suspicious activity, receive alerts, view map-based incident hotspots, and work together with local responders to reduce risk.
                </p>
            </article>
        </section>

        <section class="about-process">
            <div class="section-heading">
                <p class="eyebrow">How it works</p>
                <h2>From an alert to a safer response</h2>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <span>01</span>
                    <h4>Report</h4>
                    <p>Residents submit incidents with descriptions, severity, and location details.</p>
                </div>
                <div class="step-card">
                    <span>02</span>
                    <h4>Track</h4>
                    <p>Reports appear on the dashboard and interactive map for quick local visibility.</p>
                </div>
                <div class="step-card">
                    <span>03</span>
                    <h4>Respond</h4>
                    <p>Alerts and case updates help communities stay informed and prepared.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
