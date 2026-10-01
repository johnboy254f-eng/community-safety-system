<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

$pdo = db();
$reports = $pdo->query('SELECT * FROM reports ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cases | WatchLine</title>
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
            <h1>Community case tracker</h1>
            <p class="muted">Monitor report status, case updates, and neighborhood response progress.</p>

            <div class="panel-card table-panel">
                <table>
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Severity</th>
                            <th>Area</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($report['title']); ?></td>
                                <td><?php echo htmlspecialchars($report['incident_type']); ?></td>
                                <td><span class="badge <?php echo strtolower(str_replace(' ', '-', $report['status'] ?? 'Submitted')); ?>"><?php echo htmlspecialchars($report['status'] ?? 'Submitted'); ?></span></td>
                                <td><span class="badge <?php echo htmlspecialchars($report['severity']); ?>"><?php echo htmlspecialchars($report['severity']); ?></span></td>
                                <td><?php echo htmlspecialchars($report['neighborhood']); ?></td>
                                <td><a href="case.php?id=<?php echo (int)$report['id']; ?>">View case</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
