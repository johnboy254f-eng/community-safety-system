<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $scores = $_POST['score'] ?? [];
    $answers = array_values($scores);
    if (count($answers) === 10) {
        $total = 0;
        foreach ($answers as $index => $value) {
            $scoreValue = (int)$value;
            if ($index % 2 === 0) {
                $total += $scoreValue - 1;
            } else {
                $total += 5 - $scoreValue;
            }
        }
        $susScore = round($total * 2.5, 2);

        $pdo = db();
        $stmt = $pdo->prepare('INSERT INTO sus_responses (user_id, score, created_at) VALUES (:user_id, :score, NOW())');
        $stmt->execute([
            ':user_id' => currentUser()['id'],
            ':score' => $susScore,
        ]);
        $success = 'Your System Usability Scale score was recorded: ' . $susScore;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SUS Survey | WatchLine</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="survey-page">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="crime and report animated video.mp4" type="video/mp4">
    </video>
    <header class="topbar dashboard-bar">
        <div class="brand">WatchLine</div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="sus.php">SUS Survey</a>
            <a href="logout.php" class="btn btn-secondary">Logout</a>
        </nav>
    </header>

    <main class="survey-shell">
        <div class="survey-card">
            <h1>System Usability Scale</h1>
            <p class="muted">Please rate your agreement with each statement from 1 (Strongly disagree) to 5 (Strongly agree).</p>
            <?php if (!empty($success)): ?>
                <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="post" class="sus-form">
                <?php
                $questions = [
                    'I think that I would like to use this system frequently.',
                    'I found the system unnecessarily complex.',
                    'I thought the system was easy to use.',
                    'I think I would need the support of a technical person to be able to use this system.',
                    'I found the various functions in this system were well integrated.',
                    'I thought there was too much inconsistency in this system.',
                    'I would imagine that most people would learn to use this system very quickly.',
                    'I found the system very cumbersome to use.',
                    'I felt very confident using the system.',
                    'I needed to learn a lot of things before I could get going with this system.'
                ];
                foreach ($questions as $index => $question):
                    echo '<div class="sus-question">';
                    echo '<p>' . ($index + 1) . '. ' . htmlspecialchars($question) . '</p>';
                    echo '<div class="sus-options">';
                    for ($score = 1; $score <= 5; $score++) {
                        echo '<label><input type="radio" name="score[' . $index . ']" value="' . $score . '" required> ' . $score . '</label>';
                    }
                    echo '</div>';
                    echo '</div>';
                endforeach;
                ?>
                <button type="submit" class="btn btn-primary full-width">Submit survey</button>
            </form>
        </div>
    </main>
</body>
</html>
