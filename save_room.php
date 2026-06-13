<?php
include("db_conn/db.php");

header('Content-Type: application/json');

$room_number = $_POST['room_number'] ?? '';
$room_type   = $_POST['room_type'] ?? '';
$price       = $_POST['price'] ?? 0;
$description = $_POST['description'] ?? '';

if($room_number == "" || $room_type == ""){
    echo json_encode(["success"=>false,"message"=>"Missing data"]);
    exit;
}

$insert = $conn->query("
    INSERT INTO rooms (room_number, room_type, price, description)
    VALUES ('$room_number','$room_type','$price','$description')
");

if($insert){
    echo json_encode(["success"=>true]);
} else {
    echo json_encode(["success"=>false,"message"=>"DB insert failed"]);
}
?>