<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') {
    header('Location: ../auth/login.php');
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Fetch performances
$stmt = $conn->prepare("
    SELECT p.performance_id, u.username, e.name AS event_name, p.score, p.ranking, p.notes
    FROM performances p
    JOIN participants pa ON p.participant_id = pa.participant_id
    JOIN users u ON pa.user_id = u.user_id
    JOIN events e ON p.event_id = e.event_id
    ORDER BY e.date DESC, u.username ASC
");
$stmt->execute();
$performances = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <h2>Performance Tracking</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Participant</th>
                <th>Event</th>
                <th>Score</th>
                <th>Ranking</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($performances as $perf): ?>
                <tr>
                    <td><?= $perf['performance_id']; ?></td>
                    <td><?= htmlspecialchars($perf['username']); ?></td>
                    <td><?= htmlspecialchars($perf['event_name']); ?></td>
                    <td><?= $perf['score']; ?></td>
                    <td><?= $perf['ranking']; ?></td>
                    <td><?= htmlspecialchars($perf['notes']); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
