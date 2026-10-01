<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pdo = db();
$reports = $pdo->query('SELECT * FROM reports ORDER BY created_at DESC LIMIT 50')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Map | WatchLine</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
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

    <main class="dashboard-shell">
        <aside class="sidebar">
            <div class="profile-card">
                <h3>Live map overview</h3>
                <p>Recent community incidents displayed by severity.</p>
            </div>
            <div class="mini-stats">
                <div>
                    <strong><?php echo count($reports); ?></strong>
                    <span>Visible alerts</span>
                </div>
                <div>
                    <strong><?php echo (int)$pdo->query("SELECT COUNT(*) FROM reports WHERE severity = 'high'")->fetchColumn(); ?></strong>
                    <span>High risk</span>
                </div>
            </div>
        </aside>

        <section class="content-area">
            <div class="map-panel">
                <div class="panel-header">
                    <h2>Neighbourhood crime map</h2>
                </div>
                <div id="map"></div>
            </div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const reports = <?php echo json_encode($reports); ?>;
        const map = L.map('map').setView([-1.286389, 36.817223], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        reports.forEach(report => {
            const lat = parseFloat(report.latitude || -1.286389);
            const lon = parseFloat(report.longitude || 36.817223);
            const level = report.severity || 'medium';
            const color = level === 'high' ? '#ef4444' : level === 'medium' ? '#fbbf24' : '#34d399';
            const marker = L.circleMarker([lat, lon], {
                radius: 9,
                color,
                fillColor: color,
                fillOpacity: 0.8
            }).addTo(map);

            marker.bindPopup('<strong>' + (report.title || 'Incident') + '</strong><br>' + (report.incident_type || 'Reported') + '<br>' + (report.neighborhood || 'Unknown') + '<br><small>' + (report.created_at || '') + '</small>');
        });
    </script>
</body>
</html>
