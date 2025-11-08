<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

// Fetch analytics data
$eventData = $conn->query("
    SELECT e.event_name, COUNT(p.player_id) AS participants, COALESCE(AVG(pr.score),0) AS avg_score
    FROM events e
    LEFT JOIN player_registrations p ON e.event_id = p.event_id
    LEFT JOIN performance_records pr ON p.player_id = pr.player_id
    GROUP BY e.event_name
    ORDER BY participants DESC
    LIMIT 10;
");
?>

<div class="content">
    <h2>📈 Event Analytics Overview</h2>

    <div style="max-width: 800px;">
        <canvas id="eventChart"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('eventChart');
        const chartData = {
            labels: [
                <?php while($row = $eventData->fetch_assoc()) { 
                    echo "'".$row['event_name']."',"; 
                    $participants[] = $row['participants'];
                    $average[] = round($row['avg_score'], 2);
                } ?>
            ],
            datasets: [
                {
                    label: 'Participants',
                    data: <?= json_encode($participants ?? []) ?>,
                    borderWidth: 1,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)'
                },
                {
                    label: 'Average Score',
                    data: <?= json_encode($average ?? []) ?>,
                    borderWidth: 1,
                    backgroundColor: 'rgba(255, 206, 86, 0.6)'
                }
            ]
        };
        new Chart(ctx, { type: 'bar', data: chartData });
    </script>
</div>

<?php include '../../includes/footer.php'; ?>
