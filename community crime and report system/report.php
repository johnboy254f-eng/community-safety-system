<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$user = currentUser();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit_report') {
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? 'Theft');
    $description = trim($_POST['description'] ?? '');
    $severity = trim($_POST['severity'] ?? 'medium');
    $neighborhood = trim($_POST['neighborhood'] ?? $user['neighborhood']);
    $latitude = (float)($_POST['latitude'] ?? -1.286389);
    $longitude = (float)($_POST['longitude'] ?? 36.817223);
    $anonymous = !empty($_POST['anonymous']) ? 1 : 0;

    if ($title !== '' && $description !== '') {
        $stmt = $pdo->prepare('INSERT INTO reports (user_id, title, incident_type, description, severity, latitude, longitude, neighborhood, anonymous, status, created_at) VALUES (:user_id, :title, :incident_type, :description, :severity, :latitude, :longitude, :neighborhood, :anonymous, :status, NOW())');
        $stmt->execute([
            ':user_id' => $user['id'],
            ':title' => $title,
            ':incident_type' => $type,
            ':description' => $description,
            ':severity' => $severity,
            ':latitude' => $latitude,
            ':longitude' => $longitude,
            ':neighborhood' => $neighborhood,
            ':anonymous' => $anonymous,
            ':status' => 'Submitted',
        ]);
        header('Location: cases.php?success=1');
        exit;
    }
    $error = 'Title and description are required.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Incident | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <header class="topbar">
        <div class="brand">WatchLine</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="report.php">Report</a>
            <a href="map.php">Map</a>
            <a href="cases.php">Cases</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </nav>
    </header>

    <main class="survey-shell">
        <div class="survey-card">
            <h1>Submit a neighbourhood safety report</h1>
            <p class="muted">Report suspicious activity, theft, assault, vandalism, or other incidents in your area.</p>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="report-form">
                <input type="hidden" name="action" value="submit_report">
                <div class="field-row">
                    <label>
                        Report title
                        <input type="text" name="title" required>
                    </label>
                    <label>
                        Incident category
                        <select name="type">
                            <option value="Theft">Theft</option>
                            <option value="Burglary">Burglary</option>
                            <option value="Assault">Assault</option>
                            <option value="Vandalism">Vandalism</option>
                            <option value="Suspicious activity">Suspicious activity</option>
                            <option value="Vehicle crime">Vehicle crime</option>
                            <option value="Other">Other</option>
                        </select>
                    </label>
                </div>

                <label>
                    Description
                    <textarea name="description" rows="5" required placeholder="Describe what happened, when it occurred, and any identifying details."></textarea>
                </label>

                <div class="field-row">
                    <label>
                        Severity
                        <select name="severity">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </label>
                    <label>
                        Neighborhood
                        <input type="text" name="neighborhood" value="<?php echo htmlspecialchars($user['neighborhood']); ?>">
                    </label>
                </div>

                <div class="field-row">
                    <label>
                        Latitude
                        <input type="number" step="0.000001" name="latitude" value="-1.286389">
                    </label>
                    <label>
                        Longitude
                        <input type="number" step="0.000001" name="longitude" value="36.817223">
                    </label>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="anonymous" value="1">
                    Submit anonymously
                </label>

                <button type="submit" class="btn btn-primary full-width">Submit report</button>
            </form>
        </div>
    </main>
</body>
</html>
