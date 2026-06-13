<?php
include("db_conn/db.php");

header('Content-Type: application/json');

$name  = trim($_POST['name'] ?? '');
$price = trim($_POST['price'] ?? 0);

if($name === ""){
    echo json_encode([
        "success" => false,
        "message" => "Package name required"
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO room_packages (package_name, price) VALUES (?, ?)");
$stmt->bind_param("sd", $name, $price);

if($stmt->execute()){
    echo json_encode([
        "success" => true
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database insert failed: " . $stmt->error
    ]);
}
?>