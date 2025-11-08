<?php
header("Content-Type: application/json");
include '../config/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'send':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO notifications (sender_id, receiver_role, message, date_sent) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $data['sender_id'], $data['receiver_role'], $data['message']);
        echo $stmt->execute() ? json_encode(["status" => "sent"]) : json_encode(["status" => "error"]);
        break;

    case 'fetch':
        $role = $_GET['role'] ?? '';
        $stmt = $conn->prepare("SELECT * FROM notifications WHERE receiver_role=? ORDER BY date_sent DESC");
        $stmt->bind_param("s", $role);
        $stmt->execute();
        $result = $stmt->get_result();
        $notifications = [];
        while ($row = $result->fetch_assoc()) $notifications[] = $row;
        echo json_encode($notifications);
        break;

    default:
        echo json_encode(["message" => "Invalid action"]);
}
