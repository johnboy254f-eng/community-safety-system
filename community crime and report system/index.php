<?php
require_once __DIR__ . '/includes/db.php';
$pdo = db();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WatchLine | Neighbourhood Crime Reporting & Safety Alerts</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="landing-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <header class="topbar">
        <div class="brand">WatchLine</div>
        <nav>
            <a href="index.php">Home</a>
            <a href="#features">Features</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <?php if ($user): ?>
                <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Login</a>
                <a href="register.php" class="btn btn-secondary">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">Neighbourhood safety platform</p>
                <h1>Report crime. Receive alerts. Protect your community.</h1>
                <p class="lead">
                    WatchLine is a community safety platform that helps residents report incidents, view live alerts,
                    track suspicious activity on a neighbourhood map, and share emergency SOS updates with local officers.
                </p>
                <div class="cta-row">
                    <a href="register.php" class="btn btn-primary">Create Account</a>
                    <a href="login.php" class="btn btn-secondary">Sign In</a>
                </div>
                <ul class="hero-metrics">
                    <li><strong>24/7</strong><span>Community monitoring</span></li>
                    <li><strong>Live</strong><span>Incident alerts</span></li>
                    <li><strong>SOS</strong><span>Emergency response</span></li>
                </ul>
            </div>
            <div class="hero-panel">
                <div class="alert-card warning">
                    <span>Reported nearby</span>
                    <strong>Suspicious activity</strong>
                    <small>2.1 km away · 10 mins ago</small>
                </div>
                <div class="alert-card danger">
                    <span>High risk</span>
                    <strong>Street robbery</strong>
                    <small>1.4 km away · 5 mins ago</small>
                </div>
                <div class="alert-card success">
                    <span>Police update</span>
                    <strong>Patrol underway</strong>
                    <small>Officer response in progress</small>
                </div>
            </div>
        </section>

        <section id="features" class="feature-grid">
            <article class="feature-card">
                <h3>Anonymous Reporting</h3>
                <p>Residents can submit theft, assault, vandalism, burglary, and suspicious activity reports without exposing their identity.</p>
            </article>
            <article class="feature-card">
                <h3>Live Crime Map</h3>
                <p>Track incidents on an interactive neighbourhood map with severity-based markers and time filters.</p>
            </article>
            <article class="feature-card">
                <h3>Instant Safety Alerts</h3>
                <p>Receive real-time community warnings when incidents occur near your area or when an SOS alert is raised.</p>
            </article>
            <article class="feature-card">
                <h3>Case Tracking</h3>
                <p>Follow each report from submission to review, investigation, and resolution with officer updates.</p>
            </article>
        </section>

        <section id="about" class="about">
            <div class="section-heading">
                <p class="eyebrow">Project focus</p>
                <h2>Designed for St. Paul's University community safety research</h2>
            </div>
            <div class="about-columns">
                <div>
                    <h3>Study objective</h3>
                    <p>
                        WatchLine is designed to help urban residents report crimes, receive neighbourhood alerts,
                        and improve awareness of local safety conditions through a technology-enabled community reporting system.
                    </p>
                </div>
                <div>
                    <h3>Key principles</h3>
                    <ul>
                        <li>Community engagement</li>
                        <li>Fast incident reporting</li>
                        <li>Anonymous submissions</li>
                        <li>Officer accountability and updates</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
