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

// ✅ Handle Event Registration
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'])) {
    $event_id = $_POST['event_id'];
    $user_id = $_SESSION['user_id'];

    try {
        // Check if already registered
        $stmt = $conn->prepare("SELECT * FROM participants WHERE user_id = :user_id AND event_id = :event_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':event_id', $event_id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $error = "You are already registered for this event.";
        } else {
            // Register student
            $insert = $conn->prepare("INSERT INTO participants (user_id, event_id) VALUES (:user_id, :event_id)");
            $insert->bindParam(':user_id', $user_id, PDO::PARAM_INT);
            $insert->bindParam(':event_id', $event_id, PDO::PARAM_INT);
            $insert->execute();
            $success = "Successfully registered for the event!";
        }
    } catch (PDOException $e) {
        $error = "Database error: " . htmlspecialchars($e->getMessage());
    }
}

// ✅ Fetch available events
try {
    $events_stmt = $conn->query("SELECT * FROM events WHERE status != 'Completed' ORDER BY date ASC");
    $events = $events_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $events = [];
    $error = "Unable to fetch events: " . htmlspecialchars($e->getMessage());
}
?>

<div class="main-content">
    <div class="dashboard-header">
        <h2>📝 Register for Events</h2>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="dashboard-table">
        <?php if (!empty($events)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><?= htmlspecialchars($event['name']) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($event['date'])) ?></td>
                            <td><?= htmlspecialchars($event['type']) ?></td>
                            <td><?= htmlspecialchars($event['status']) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="event_id" value="<?= $event['event_id'] ?>">
                                    <button type="submit" class="btn btn-primary">Register</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No available events at the moment.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
