
<?php
// submit_order.php

$servername = "localhost";
$username = "root";
$password = "";
$database = "hotel_datasight";

// Connect to database
$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die(json_encode(['status' => 'error', 'message' => 'Database connection failed']));
}

// Collect POST data
$tableNumber = $_POST['table_number'] ?? '';
$waiterName = $_POST['waiter_name'] ?? '';
$orderItems = $_POST['order_items'] ?? '';

// Validate
if (empty($tableNumber) || empty($waiterName) || empty($orderItems)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
    exit;
}

// Ensure orderItems is JSON string if passed as array
if (is_array($orderItems)) {
    $orderItemsJson = json_encode($orderItems, JSON_UNESCAPED_UNICODE);
} else {
    $orderItemsJson = $orderItems; // already JSON string
}

// Insert into order_receipts
$stmt = $conn->prepare("INSERT INTO order_receipts (table_number, waiter_name, order_items, status, order_time)
                        VALUES (?, ?, ?, 'pending', NOW())");
$stmt->bind_param("sss", $tableNumber, $waiterName, $orderItemsJson);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Order saved']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Insert failed']);
}

$stmt->close();
$conn->close();
?>
