<?php
$servername = "localhost";
$username = "multidos_hotel_datasight";
$password = "U8Qpv7NuSqnVWZLbjMvu";
$database = "multidos_hotel_datasight";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "DB connection failed"]));
}

if (!isset($_POST['receipt_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing receipt_id"]);
    exit;
}

$receiptId = intval($_POST['receipt_id']);

// Get the order items before canceling
$sql = "SELECT order_items FROM order_receipts WHERE id = $receiptId AND status = 'pending'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo json_encode(["status" => "error", "message" => "Receipt not found or already processed"]);
    exit;
}

$row = $result->fetch_assoc();
$orderItems = json_decode($row['order_items'], true);

// Restore product stock
if (is_array($orderItems)) {
    foreach ($orderItems as $item) {
        $productName = $conn->real_escape_string($item['product_name'] ?? $item['product'] ?? $item['name']);
        $qty = intval($item['quantity'] ?? $item['qty'] ?? 1);

        // Add back to stock
        $conn->query("UPDATE product SET quantity = quantity + $qty WHERE product_name = '$productName'");
    }
}

// Mark the bill as canceled
$conn->query("UPDATE order_receipts SET status = 'canceled' WHERE id = $receiptId");

echo json_encode(["status" => "success", "message" => "Bill canceled and stock restored"]);

$conn->close();
?>
