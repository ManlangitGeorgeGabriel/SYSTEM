<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

if (isset($_POST['generate'])) {
    $event_id = $_POST['event_id'];

    // Fetch all participants for this event
    $participants = $conn->query("
        SELECT team_name 
        FROM participants 
        WHERE event_id = $event_id
    ");

    $teams = [];
    while ($row = $participants->fetch_assoc()) {
        $teams[] = $row['team_name'];
    }

    // Check number of teams
    $count = count($teams);
    if ($count < 2) {
        echo "<script>alert('Not enough teams to generate a bracket!');</script>";
    } else {
        shuffle($teams); // Randomize matchups
        $pairings = [];

        for ($i = 0; $i < $count; $i += 2) {
            $team1 = $teams[$i];
            $team2 = ($i + 1 < $count) ? $teams[$i + 1] : "BYE";

            $pairings[] = [
                "team1" => $team1,
                "team2" => $team2
            ];
        }

        // Store in database
        $stmt = $conn->prepare("INSERT INTO brackets (event_id, match_pairing) VALUES (?, ?)");
        $json_pairings = json_encode($pairings);
        $stmt->bind_param("is", $event_id, $json_pairings);

        if ($stmt->execute()) {
            echo "<script>alert('Bracket generated successfully!'); window.location='view_bracket.php?event_id=$event_id';</script>";
        } else {
            echo "<script>alert('Error generating bracket!');</script>";
        }
    }
}

// Fetch events for selection
$events = $conn->query("SELECT * FROM events WHERE status != 'Completed'");
?>

<div class="content">
    <h2>Generate Game Bracket</h2>
    <form method="POST">
        <label>Select Event:</label>
        <select name="event_id" required>
            <option value="">-- Choose Event --</option>
            <?php while ($event = $events->fetch_assoc()): ?>
                <option value="<?= $event['event_id'] ?>"><?= $event['name'] ?> (<?= $event['type'] ?>)</option>
            <?php endwhile; ?>
        </select>
        <button type="submit" name="generate">Generate Bracket</button>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
