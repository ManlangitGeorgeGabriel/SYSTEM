<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? 'Guest';
$base = '/Ynnacapstone'; // ✅ must match your actual folder name
?>

<div class="sidebar bg-light border-end p-3" style="width:250px; min-height:100vh;">
  <h5 class="fw-bold mb-4">Menu</h5>
  <ul class="nav flex-column">
    <?php
      switch ($role) {
        case 'Admin':
          echo '
            <li class="nav-item"><a href="'.$base.'/admin/dashboard.php" class="nav-link">🏠 Dashboard</a></li>
            <li class="nav-item"><a href="'.$base.'/admin/manage_users.php" class="nav-link">👥 Manage Users</a></li>
            <li class="nav-item"><a href="'.$base.'/admin/manage_events.php" class="nav-link">📅 Manage Events</a></li>
            <li class="nav-item"><a href="'.$base.'/admin/generate_reports.php" class="nav-link">📊 Reports</a></li>
            <li class="nav-item"><a href="'.$base.'/admin/notifications.php" class="nav-link">🔔 Notifications</a></li>
          ';
          break;

        case 'Teacher':
          echo '
            <li class="nav-item"><a href="'.$base.'/teacher/dashboard.php" class="nav-link">🏠 Dashboard</a></li>
            <li class="nav-item"><a href="'.$base.'/teacher/view_events.php" class="nav-link">📅 View Events</a></li>
            <li class="nav-item"><a href="'.$base.'/teacher/performance_tracking.php" class="nav-link">📈 Performance</a></li>
            <li class="nav-item"><a href="'.$base.'/teacher/notifications.php" class="nav-link">🔔 Notifications</a></li>
          ';
          break;

        case 'Student':
          echo '
            <li class="nav-item"><a href="'.$base.'/students/dashboard.php" class="nav-link">🏠 Dashboard</a></li>
            <li class="nav-item"><a href="'.$base.'/students/register_event.php" class="nav-link">📝 Register Event</a></li>
            <li class="nav-item"><a href="'.$base.'/students/my_performance.php" class="nav-link">🏆 My Performance</a></li>
            <li class="nav-item"><a href="'.$base.'/students/notifications.php" class="nav-link">🔔 Notifications</a></li>
          ';
          break;

        default:
          echo '<li class="nav-item"><a href="'.$base.'/index.php" class="nav-link">🏠 Home</a></li>';
      }
    ?>
  </ul>
</div>
