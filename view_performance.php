<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

$event_id = $_GET['event_id'] ?? null;

if (!$event_id) {
    echo "<script>alert('No event selected!'); window.location='record_performance.php';</script>";
    exit;
}

$event = $conn->query("SELECT * FROM events WHERE event_id = $event_id")->fetch_assoc();

$query = "
    SELECT p.team_name, u.username, pr.score, pr.ranking, pr.notes
    FROM performances pr
    JOIN participants p ON pr.participant_id = p.participant_id
    JOIN users u ON p.user_id = u.user_id
    WHERE pr.event_id = $event_id
    ORDER BY pr.ranking ASC
";
$result = $conn->query($query);
?>

<div class="content">
    <h2>Performance Results – <?= htmlspecialchars($event['name']) ?></h2>
    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Team / Player</th>
                <th>Score</th>
                <th>Ranking</th>
                <th>Notes</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['team_name'] ?: $row['username']) ?></td>
                    <td><?= $row['score'] ?></td>
                    <td><?= $row['ranking'] ?></td>
                    <td><?= htmlspecialchars($row['notes']) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No performance data recorded yet for this event.</p>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
