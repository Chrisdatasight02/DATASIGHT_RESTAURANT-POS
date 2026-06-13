<?php 


include("db_conn/db.php");

$occupied = $conn->query("SELECT COUNT(*) as c FROM stays WHERE status='ACTIVE'")->fetch_assoc()['c'];
$available = $conn->query("SELECT COUNT(*) as c FROM rooms WHERE status='AVAILABLE'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT SUM(balance) as b FROM stays WHERE status='ACTIVE'")->fetch_assoc()['b'];

echo json_encode([
    "occupied" => $occupied,
    "available" => $available,
    "pending" => $pending
]);



?>