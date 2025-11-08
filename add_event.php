<?php
include '../../config/db.php';
include '../../includes/header.php';
include '../../includes/sidebar.php';
include '../../includes/navbar.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $type = $_POST['type'];
    $organizer_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO events (name, description, date, type, organizer_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $name, $description, $date, $type, $organizer_id);

    if ($stmt->execute()) {
        echo "<script>alert('Event added successfully!'); window.location='view_event.php';</script>";
    } else {
        echo "<script>alert('Error adding event!');</script>";
    }
}
?>

<div class="content">
    <h2>Add Event</h2>
    <form method="POST">
        <label>Event Name:</label>
        <input type="text" name="name" required>

        <label>Description:</label>
        <textarea name="description"></textarea>

        <label>Date:</label>
        <input type="datetime-local" name="date" required>

        <label>Type:</label>
        <select name="type">
            <option value="Tournament">Tournament</option>
            <option value="Competition">Competition</option>
            <option value="Seminar">Seminar</option>
        </select>

        <button type="submit">Add Event</button>
    </form>
</div>

<?php include '../../includes/footer.php'; ?>
