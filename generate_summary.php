<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

// Query: event summaries
$query = "
    SELECT 
        e.event_id,
        e.event_name,
        COUNT(p.player_id) AS total_participants,
        COALESCE(AVG(pr.score), 0) AS avg_score,
        MAX(pr.score) AS highest_score
    FROM events e
    LEFT JOIN player_registrations p ON e.event_id = p.event_id
    LEFT JOIN performance_records pr ON p.player_id = pr.player_id
    GROUP BY e.event_id
    ORDER BY e.start_date DESC;
";

$result = $conn->query($query);
?>

<div class="content">
    <h2>📋 Event Summary Report</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Event Name</th>
                <th>Total Participants</th>
                <th>Average Score</th>
                <th>Highest Score</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['event_name']) ?></td>
                    <td><?= $row['total_participants'] ?></td>
                    <td><?= number_format($row['avg_score'], 2) ?></td>
                    <td><?= $row['highest_score'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No events found for summary.</p>
    <?php endif; ?>

    <form method="POST" action="export_summary.php" style="margin-top: 15px;">
        <button type="submit">⬇️ Export as CSV</button>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
