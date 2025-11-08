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
?>

<div class="page-container">
    <?php include('../includes/sidebar.php'); ?>

    <div class="main-content">
        <h2>📊 Reports</h2>
        <p>Reports generation will show analytics, event summaries, and player performance.</p>
        <!-- Future: Connect with modules/reports/generate_summary.php -->
    </div>
</div>

<?php include('../includes/footer.php'); ?>
