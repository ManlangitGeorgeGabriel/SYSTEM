<?php
header("Content-Type: application/json");
include '../config/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'fetch':
        $sql = "SELECT * FROM events ORDER BY start_date DESC";
        $result = $conn->query($sql);
        $events = [];
        while ($row = $result->fetch_assoc()) {
            $events[] = $row;
        }
        echo json_encode($events);
        break;

    case 'add':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO events (event_name, description, start_date, end_date, location) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $data['event_name'], $data['description'], $data['start_date'], $data['end_date'], $data['location']);
        echo $stmt->execute() ? json_encode(["status" => "success"]) : json_encode(["status" => "error"]);
        break;

    case 'update':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("UPDATE events SET event_name=?, description=?, start_date=?, end_date=?, location=? WHERE event_id=?");
        $stmt->bind_param("sssssi", $data['event_name'], $data['description'], $data['start_date'], $data['end_date'], $data['location'], $data['event_id']);
        echo $stmt->execute() ? json_encode(["status" => "updated"]) : json_encode(["status" => "error"]);
        break;

    case 'delete':
        $id = $_GET['id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM events WHERE event_id=?");
        $stmt->bind_param("i", $id);
        echo $stmt->execute() ? json_encode(["status" => "deleted"]) : json_encode(["status" => "error"]);
        break;

    default:
        echo json_encode(["message" => "Invalid action"]);
}
