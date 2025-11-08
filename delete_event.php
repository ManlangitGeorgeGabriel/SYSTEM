<?php
include '../../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM events WHERE event_id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Event deleted successfully!'); window.location='view_event.php';</script>";
    } else {
        echo "<script>alert('Error deleting event!');</script>";
    }
}
?>
