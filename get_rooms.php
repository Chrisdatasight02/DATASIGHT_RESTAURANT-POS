<?php 
include("db_conn/db.php");

header('Content-Type: application/json');

// GET ALL ROOMS (no filters first - for debugging)
$result = $conn->query("
    SELECT room_number, room_type, status 
    FROM rooms
");

$rooms = [];

while ($row = $result->fetch_assoc()) {
    $rooms[] = [
        "number" => $row['room_number'],
        "type" => $row['room_type'],
        "status" => $row['status']
    ];
}

echo json_encode($rooms);
?>