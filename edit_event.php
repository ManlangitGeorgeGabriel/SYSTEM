<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

$event_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE events SET name=?, description=?, date=?, type=?, status=? WHERE event_id=?");
    $stmt->bind_param("sssssi", $name, $description, $date, $type, $status, $event_id);

    if ($stmt->execute()) {
        echo "<script>alert('Event updated successfully!'); window.location='view_event.php';</script>";
    } else {
        echo "<script>alert('Error updating event!');</script>";
    }
}

$result = $conn->query("SELECT * FROM events WHERE event_id = $event_id");
$event = $result->fetch_assoc();
?>

<div class="content">
    <h2>Edit Event</h2>
    <form method="POST">
        <label>Event Name:</label>
        <input type="text" name="name" value="<?= $event['name'] ?>" required>

        <label>Description:</label>
        <textarea name="description"><?= $event['description'] ?></textarea>

        <label>Date:</label>
        <input type="datetime-local" name="date" value="<?= date('Y-m-d\TH:i', strtotime($event['date'])) ?>" required>

        <label>Type:</label>
        <input type="text" name="type" value="<?= $event['type'] ?>">

        <label>Status:</label>
        <select name="status">
            <option value="Planned" <?= $event['status'] == 'Planned' ? 'selected' : '' ?>>Planned</option>
            <option value="Ongoing" <?= $event['status'] == 'Ongoing' ? 'selected' : '' ?>>Ongoing</option>
            <option value="Completed" <?= $event['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
        </select>

        <button type="submit">Update Event</button>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
