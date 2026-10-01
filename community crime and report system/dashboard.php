<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$user = currentUser();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'submit_report') {
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? '');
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

        $reportId = $pdo->lastInsertId();
        $notification = $pdo->prepare('INSERT INTO notifications (report_id, message, created_at) VALUES (:report_id, :message, NOW())');
        $notification->execute([
            ':report_id' => $reportId,
            ':message' => $title . ' reported in ' . $neighborhood,
        ]);

        $success = 'Your safety alert has been submitted successfully.';
    } else {
        $error = 'Title and description are required.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'sos_alert') {
    $neighborhood = trim($_POST['neighborhood'] ?? $user['neighborhood']);
    $latitude = (float)($_POST['latitude'] ?? -1.286389);
    $longitude = (float)($_POST['longitude'] ?? 36.817223);
    $stmt = $pdo->prepare('INSERT INTO reports (user_id, title, incident_type, description, severity, latitude, longitude, neighborhood, anonymous, status, created_at) VALUES (:user_id, :title, :incident_type, :description, :severity, :latitude, :longitude, :neighborhood, 1, :status, NOW())');
    $stmt->execute([
        ':user_id' => $user['id'],
        ':title' => 'Emergency SOS Alert',
        ':incident_type' => 'Emergency',
        ':description' => 'Resident triggered an SOS emergency alert for immediate assistance.',
        ':severity' => 'high',
        ':latitude' => $latitude,
        ':longitude' => $longitude,
        ':neighborhood' => $neighborhood,
        ':status' => 'Under review',
    ]);
    $success = 'SOS alert sent to the neighbourhood response team.';
}

$stmt = $pdo->query('SELECT * FROM reports ORDER BY created_at DESC LIMIT 12');
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalReports = (int)$pdo->query('SELECT COUNT(*) FROM reports')->fetchColumn();
$criticalReports = (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE severity = 'high'")->fetchColumn();
$neighborhoods = (int)$pdo->query('SELECT COUNT(DISTINCT neighborhood) FROM reports')->fetchColumn();
$userReports = (int)$pdo->query('SELECT COUNT(*) FROM reports WHERE user_id = ' . (int)$user['id'])->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | WatchLine</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="dashboard-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <header class="topbar dashboard-bar">
        <div class="brand">WatchLine</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="report.php">Report</a>
            <a href="map.php">Map</a>
            <a href="cases.php">Cases</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="sus.php">SUS Survey</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </nav>
    </header>

    <main class="dashboard-shell">
        <aside class="sidebar">
            <div class="profile-card">
                <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                <p><?php echo htmlspecialchars($user['neighborhood']); ?></p>
            </div>
            <div class="mini-stats">
                <div>
                    <strong><?php echo $totalReports; ?></strong>
                    <span>Total reports</span>
                </div>
                <div>
                    <strong><?php echo $criticalReports; ?></strong>
                    <span>High risk</span>
                </div>
                <div>
                    <strong><?php echo $neighborhoods; ?></strong>
                    <span>Areas</span>
                </div>
                <div>
                    <strong><?php echo $userReports; ?></strong>
                    <span>Your reports</span>
                </div>
            </div>
        </aside>

        <section class="content-area">
            <?php if (!empty($success)): ?>
                <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="cards-row">
                <div class="info-card">
                    <span>Community safety</span>
                    <strong>82%</strong>
                    <small>Average neighborhood confidence</small>
                </div>
                <div class="info-card">
                    <span>Live alerts</span>
                    <strong><?php echo count($reports); ?></strong>
                    <small>Recent reports in the network</small>
                </div>
                <div class="info-card">
                    <span>Response speed</span>
                    <strong>11 min</strong>
                    <small>Average alert broadcast time</small>
                </div>
            </div>

            <div class="quick-actions">
                <a href="report.php" class="btn btn-primary">New Incident Report</a>
                <form method="post" class="inline-sos-form">
                    <input type="hidden" name="action" value="sos_alert">
                    <input type="hidden" name="latitude" value="-1.286389">
                    <input type="hidden" name="longitude" value="36.817223">
                    <button type="submit" class="btn btn-danger">Send SOS Alert</button>
                </form>
            </div>

            <div class="map-panel">
                <div class="panel-header">
                    <h2>Interactive Crime Map</h2>
                </div>
                <div id="map"></div>
            </div>

            <div class="panel-grid">
                <div class="panel-card">
                    <div class="panel-header">
                        <h3>Quick alert report</h3>
                    </div>
                    <form method="post" class="report-form">
                        <input type="hidden" name="action" value="submit_report">
                        <div class="field-row">
                            <label>
                                Report title
                                <input type="text" name="title" required>
                            </label>
                            <label>
                                Incident type
                                <select name="type">
                                    <option value="Theft">Theft</option>
                                    <option value="Harassment">Harassment</option>
                                    <option value="Suspicious activity">Suspicious activity</option>
                                    <option value="Vandalism">Vandalism</option>
                                    <option value="Vehicle crime">Vehicle crime</option>
                                    <option value="Assault">Assault</option>
                                </select>
                            </label>
                        </div>
                        <label>
                            Description
                            <textarea name="description" rows="4" required></textarea>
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
                        <button type="submit" class="btn btn-primary">Submit report</button>
                    </form>
                </div>

                <div class="panel-card">
                    <div class="panel-header">
                        <h3>Recent alerts</h3>
                    </div>
                    <div id="notificationPanel" class="notification-panel"></div>
                </div>
            </div>

            <div class="panel-card table-panel">
                <div class="panel-header">
                    <h3>Recent incident reports</h3>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Severity</th>
                            <th>Area</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($report['title']); ?></td>
                                <td><?php echo htmlspecialchars($report['incident_type']); ?></td>
                                <td><span class="badge <?php echo htmlspecialchars($report['severity']); ?>"><?php echo htmlspecialchars($report['severity']); ?></span></td>
                                <td><?php echo htmlspecialchars($report['neighborhood']); ?></td>
                                <td><?php echo htmlspecialchars($report['created_at']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="assets/js/app.js"></script>
    <script>
        const reports = <?php echo json_encode($reports); ?>;
        document.addEventListener('DOMContentLoaded', function () {
            initMap(reports);
            pollNotifications();
        });
    </script>
</body>
</html>
