<?php
// get_orders.php

header('Content-Type: application/json');

// Connect to DB
$conn = new mysqli("localhost", "root", "", "hotel_datasight");
if ($conn->connect_error) {
  echo json_encode(['status' => 'error', 'message' => 'DB connection failed']);
  exit;
}

// Get section (Kitchen or Bar)
$section = $_GET['section'] ?? 'Kitchen';
$section = $conn->real_escape_string($section);

// Fetch recent orders (e.g. last 2 hours)
$sql = "SELECT * FROM waiter_orders WHERE section = '$section' ORDER BY order_time DESC LIMIT 50";
$result = $conn->query($sql);

$orders = [];
while ($row = $result->fetch_assoc()) {
  $orders[] = $row;
}

echo json_encode(['status' => 'success', 'orders' => $orders]);
$conn->close();
