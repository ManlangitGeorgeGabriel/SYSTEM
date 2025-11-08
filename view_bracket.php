<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

$event_id = $_GET['event_id'] ?? null;

if (!$event_id) {
    echo "<script>alert('No event selected!'); window.location='../../admin/manage_events.php';</script>";
    exit;
}

// Get event details
$event = $conn->query("SELECT name FROM events WHERE event_id = $event_id")->fetch_assoc();

// Get brackets
$brackets = $conn->query("SELECT * FROM brackets WHERE event_id = $event_id ORDER BY round ASC");
?>

<div class="content">
    <h2>View Bracket: <?= htmlspecialchars($event['name']) ?></h2>
    <?php if ($brackets->num_rows > 0): ?>
        <?php while ($row = $brackets->fetch_assoc()): ?>
            <?php $matches = json_decode($row['match_pairing'], true); ?>
            <div class="bracket-round">
                <h3>Round <?= $row['round'] ?></h3>
                <table border="1" cellpadding="10">
                    <tr>
                        <th>Team 1</th>
                        <th>Team 2</th>
                        <th>Status</th>
                    </tr>
                    <?php foreach ($matches as $match): ?>
                        <tr>
                            <td><?= htmlspecialchars($match['team1']) ?></td>
                            <td><?= htmlspecialchars($match['team2']) ?></td>
                            <td><?= $row['status'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No bracket generated yet for this event.</p>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
