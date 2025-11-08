<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

$user_id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY sent_at DESC");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
?>

<div class="content">
    <h2>My Notifications</h2>

    <?php if ($result->num_rows > 0): ?>
        <table border="1" cellpadding="10">
            <tr>
                <th>Message</th>
                <th>Type</th>
                <th>Sent At</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['message']) ?></td>
                    <td><?= htmlspecialchars($row['type']) ?></td>
                    <td><?= $row['sent_at'] ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No notifications yet.</p>
    <?php endif; ?>
</div>

<?php include '../../includes/footer.php'; ?>
