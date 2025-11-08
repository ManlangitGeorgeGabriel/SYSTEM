<?php
header("Content-Type: application/json");
include '../config/db.php';

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'generate':
        $event_id = $_GET['event_id'] ?? 0;
        $players = $conn->query("SELECT player_id FROM player_registrations WHERE event_id=$event_id ORDER BY RAND()");
        $pairs = [];
        $round = 1;

        $playerArr = [];
        while ($row = $players->fetch_assoc()) $playerArr[] = $row['player_id'];

        for ($i = 0; $i < count($playerArr); $i += 2) {
            $p1 = $playerArr[$i];
            $p2 = $playerArr[$i + 1] ?? null;
            $conn->query("INSERT INTO brackets (event_id, player1_id, player2_id, round) VALUES ($event_id, '$p1', '$p2', $round)");
        }
        echo json_encode(["status" => "bracket_generated"]);
        break;

    case 'fetch':
        $event_id = $_GET['event_id'] ?? 0;
        $result = $conn->query("SELECT * FROM brackets WHERE event_id=$event_id ORDER BY round");
        $brackets = [];
        while ($row = $result->fetch_assoc()) $brackets[] = $row;
        echo json_encode($brackets);
        break;

    default:
        echo json_encode(["message" => "Invalid action"]);
}
