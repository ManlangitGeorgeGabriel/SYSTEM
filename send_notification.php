<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $recipient_id = $_POST['recipient_id'];
    $message = $_POST['message'];
    $type = $_POST['type'];
    $sender_id = $_SESSION['user_id'];

    // If recipient_id is "all", send to every user
    if ($recipient_id === "all") {
        $users = $conn->query("SELECT user_id FROM users");
        while ($row = $users->fetch_assoc()) {
            $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
            $stmt->bind_param("iss", $row['user_id'], $message, $type);
            $stmt->execute();
        }
        echo "<script>alert('Notification sent to all users!');</script>";
    } else {
        // Send to a specific user
        $stmt = $conn->prepare("INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $recipient_id, $message, $type);
        if ($stmt->execute()) {
            echo "<script>alert('Notification sent successfully!');</script>";
        } else {
            echo "<script>alert('Failed to send notification.');</script>";
        }
    }
}

// Fetch all users for selection
$users = $conn->query("SELECT user_id, username, role FROM users ORDER BY role, username");
?>

<div class="content">
    <h2>Send Notification</h2>
    <form method="POST">
        <label>Recipient:</label>
        <select name="recipient_id" required>
            <option value="all">All Users</option>
            <?php while ($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['user_id'] ?>">
                    <?= htmlspecialchars($u['username']) ?> (<?= $u['role'] ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Message:</label>
        <textarea name="message" rows="4" required></textarea>

        <label>Type:</label>
        <select name="type" required>
            <option value="In-App">In-App</option>
            <option value="Email">Email (Simulated)</option>
        </select>

        <button type="submit">Send Notification</button>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
