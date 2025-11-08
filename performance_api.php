<?php
header("Content-Type: application/json");
include '../config/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'record':
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $conn->prepare("INSERT INTO performance_records (player_id, event_id, score, remarks) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $data['player_id'], $data['event_id'], $data['score'], $data['remarks']);
        echo $stmt->execute() ? json_encode(["status" => "recorded"]) : json_encode(["status" => "error"]);
        break;

    case 'view':
        $event_id = $_GET['event_id'] ?? 0;
        $result = $conn->query("
            SELECT p.name AS player_name, pr.score, pr.remarks
            FROM performance_records pr
            JOIN players p ON p.player_id = pr.player_id
            WHERE pr.event_id = $event_id
            ORDER BY pr.score DESC
        ");
        $records = [];
        while ($row = $result->fetch_assoc()) $records[] = $row;
        echo json_encode($records);
        break;

    default:
        echo json_encode(["message" => "Invalid action"]);
}
