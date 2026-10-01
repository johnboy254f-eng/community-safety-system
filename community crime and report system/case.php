<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$report = $pdo->prepare('SELECT * FROM reports WHERE id = :id LIMIT 1');
$report->execute([':id' => $id]);
$report = $report->fetch(PDO::FETCH_ASSOC);

if (!$report) {
    header('Location: cases.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Details | WatchLine</title>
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
            <h1><?php echo htmlspecialchars($report['title']); ?></h1>
            <p class="muted">Case ID: #<?php echo (int)$report['id']; ?> · <?php echo htmlspecialchars($report['created_at']); ?></p>

            <div class="field-row">
                <div class="panel-card">
                    <h3>Incident details</h3>
                    <p><strong>Type:</strong> <?php echo htmlspecialchars($report['incident_type']); ?></p>
                    <p><strong>Severity:</strong> <span class="badge <?php echo htmlspecialchars($report['severity']); ?>"><?php echo htmlspecialchars($report['severity']); ?></span></p>
                    <p><strong>Status:</strong> <span class="badge <?php echo strtolower(str_replace(' ', '-', $report['status'] ?? 'Submitted')); ?>"><?php echo htmlspecialchars($report['status'] ?? 'Submitted'); ?></span></p>
                    <p><strong>Location:</strong> <?php echo htmlspecialchars($report['neighborhood']); ?></p>
                    <p><strong>Coordinates:</strong> <?php echo htmlspecialchars($report['latitude']); ?>, <?php echo htmlspecialchars($report['longitude']); ?></p>
                </div>

                <div class="panel-card">
                    <h3>Resident report</h3>
                    <p><?php echo nl2br(htmlspecialchars($report['description'])); ?></p>
                </div>
            </div>

            <div class="panel-card">
                <h3>Police update</h3>
                <p class="muted">Status is currently tracked as <?php echo htmlspecialchars($report['status'] ?? 'Submitted'); ?>, and officers can continue monitoring the case from the management queue.</p>
            </div>
        </div>
    </main>
</body>
</html>
