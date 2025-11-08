<?php
session_start();
include 'config/db.php';

if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'Admin':
            header("Location: admin/dashboard.php");
            exit;
        case 'Teacher':
            header("Location: teacher/dashboard.php");
            exit;
        case 'Student':
            header("Location: student/dashboard.php");
            exit;
    }
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<main class="main-content text-center">
    <div class="welcome-section">
        <h1>Welcome to <span style="color:#007bff;">YCapstone</span></h1>
        <p>Your all-in-one platform for school event management, tournament bracketing, and performance tracking.</p>
        <div class="actions">
            <a href="auth/login.php" class="btn btn-primary">Login</a>
            <a href="auth/register.php" class="btn btn-outline-primary">Register</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
