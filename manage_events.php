<?php
session_start();
include('../config/db.php');
include('../includes/header.php');
include('../includes/navbar.php');

// Only Admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header('Location: ../auth/login.php');
    exit();
}

// Fetch events with organizer
$stmt = $conn->prepare("
    SELECT e.event_id, e.name, e.description, e.date, e.type, e.status, u.username AS organizer_name
    FROM events e
    LEFT JOIN users u ON e.organizer_id = u.user_id
");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="page-container">
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <h2>📅 Manage Events</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Organizer</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($events as $event): ?>
                    <tr>
                        <td><?= $event['event_id']; ?></td>
                        <td><?= htmlspecialchars($event['name']); ?></td>
                        <td><?= htmlspecialchars($event['description']); ?></td>
                        <td><?= $event['date']; ?></td>
                        <td><?= $event['type']; ?></td>
                        <td><?= $event['status']; ?></td>
                        <td><?= htmlspecialchars($event['organizer_name']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
