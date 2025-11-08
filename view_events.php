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

// Fetch all events
$stmt = $conn->prepare("SELECT e.event_id, e.name, e.description, e.date, e.type, e.status, u.username AS organizer_name
                        FROM events e
                        LEFT JOIN users u ON e.organizer_id = u.user_id
                        ORDER BY e.date DESC");
$stmt->execute();
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <h2>All Events</h2>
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

<?php include '../includes/footer.php'; ?>
