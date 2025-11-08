<?php
session_start();
require_once '../config/db.php';

// ✅ Ensure only Teacher can access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Teacher') {
    header('Location: ../auth/login.php');
    exit();
}

include '../includes/header.php';
include '../includes/navbar.php';
include '../includes/sidebar.php';
?>

<div class="main-content">
    <div class="dashboard-header">
        <h2>🔔 Teacher Notifications</h2>
    </div>

    <?php
    try {
        // Fetch notifications for the logged-in teacher
        $stmt = $conn->prepare("SELECT * FROM notifications WHERE user_id = :user_id ORDER BY sent_at DESC");
        $stmt->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo '<div class="alert alert-danger">Error fetching notifications: ' . htmlspecialchars($e->getMessage()) . '</div>';
        $notifications = [];
    }
    ?>

    <div class="dashboard-table">
        <?php if (!empty($notifications)): ?>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Message</th>
                        <th>Type</th>
                        <th>Date Sent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($notifications as $index => $note): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($note['message']) ?></td>
                            <td><?= htmlspecialchars($note['type']) ?></td>
                            <td><?= date('Y-m-d H:i', strtotime($note['sent_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No notifications yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
