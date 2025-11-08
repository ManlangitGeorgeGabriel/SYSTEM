<?php
session_start();
require_once '../config/db.php';

// ✅ Only allow Students
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Student') {
    header('Location: ../auth/login.php');
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';

// Fetch student performances
$user_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("
        SELECT p.performance_id, e.name AS event_name, e.date AS event_date, p.score, p.ranking, p.notes
        FROM performances p
        INNER JOIN participants pa ON pa.participant_id = p.participant_id
        INNER JOIN events e ON e.event_id = p.event_id
        WHERE pa.user_id = :user_id
        ORDER BY e.date DESC
    ");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $performances = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $performances = [];
    $error = "Unable to fetch performance data: " . htmlspecialchars($e->getMessage());
}
?>

<div class="main-content">
    <div class="dashboard-header">
        <h2>🏆 My Performance</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="dashboard-table">
        <?php if (!empty($performances)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Ranking</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($performances as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['event_name']) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($p['event_date'])) ?></td>
                            <td><?= htmlspecialchars($p['score']) ?></td>
                            <td><?= htmlspecialchars($p['ranking']) ?></td>
                            <td><?= htmlspecialchars($p['notes']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have no performance records yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
