<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <!-- ✅ Brand -->
    <a class="navbar-brand" href="index.php">
      <img src="assets/images/logo.png" alt="Logo" width="30" height="30" class="d-inline-block align-text-top">
      YCapstone
    </a>

    <!-- ✅ Mobile toggle -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- ✅ Navigation links -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <!-- Common links -->
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>

        <?php if (isset($_SESSION['role'])): ?>
          <!-- Role-based dashboards -->
          <?php if ($_SESSION['role'] === 'Admin'): ?>
            <li class="nav-item"><a class="nav-link" href="admin/dashboard.php">Admin Dashboard</a></li>
          <?php elseif ($_SESSION['role'] === 'Teacher'): ?>
            <li class="nav-item"><a class="nav-link" href="teacher/dashboard.php">Teacher Dashboard</a></li>
          <?php elseif ($_SESSION['role'] === 'Student'): ?>
            <li class="nav-item"><a class="nav-link" href="student/dashboard.php">Student Dashboard</a></li>
          <?php endif; ?>
          <!-- Logout -->
          <li class="nav-item"><a class="nav-link text-danger" href="auth/logout.php">Logout</a></li>
        <?php else: ?>
          <!-- Guest options -->
          <li class="nav-item"><a class="nav-link" href="auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="auth/register.php">Signup</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
