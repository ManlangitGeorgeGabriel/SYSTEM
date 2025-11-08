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
?>

<div class="main-content">
    <div class="dashboard-header">
        <h2>🏫 Teacher Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']); ?>!</p>
    </div>

    <div class="stats-cards">
        <div class="card">
            <h3>📅 Events</h3>
            <p><a href="view_events.php" class="btn btn-primary">View Events</a></p>
        </div>
        <div class="card">
            <h3>📈 Performance</h3>
            <p><a href="performance_tracking.php" class="btn btn-primary">Track Performance</a></p>
        </div>
        <div class="card">
            <h3>🔔 Notifications</h3>
            <p><a href="notifications.php" class="btn btn-primary">View Notifications</a></p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
