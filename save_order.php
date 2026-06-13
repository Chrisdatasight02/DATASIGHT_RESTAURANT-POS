<?php



date_default_timezone_set('Africa/Nairobi'); // ✅ set to your correct timezone
session_start();
include("db_conn/db.php");

// save_order.php




if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = $_POST['room_number'] ?? '';
    $table_number = $_POST['table_number'] ?? '';
    $waiter_name = $_POST['waiter_name'] ?? '';
    $order_items = $_POST['order_items'] ?? '';
    $destination = $_POST['destination'] ?? '';
    $order_type = $_POST['order_type'] ?? 'table';



    
// ✅ Set MySQL session timezone to Nairobi
$conn->query("SET time_zone = '+03:00'");

if (!$waiter_name || !$order_items || !$destination) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}

// ✅ شرط حسب نوع الطلب
if ($order_type === 'ROOM' && !$room_number) {
    http_response_code(400);
    echo json_encode(['error' => 'Room number is required for ROOM orders']);
    exit;
}

if ($order_type === 'TABLE' && !$table_number) {
    http_response_code(400);
    echo json_encode(['error' => 'Table number is required for TABLE orders']);
    exit;
}
    // Decode order items JSON
    $items = json_decode($order_items, true);
    if (!is_array($items)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid order_items format']);
        exit;
    }

    // Start transaction
    $conn->begin_transaction();

    try {
        // Loop through each product to check and deduct stock
        foreach ($items as $item) {
            // Get product name (try 'product_name' or 'name')
            $product_name = $item['product_name'] ?? ($item['name'] ?? null);
            $ordered_qty = isset($item['quantity']) ? (int)$item['quantity'] : 0;

            if (!$product_name || $ordered_qty <= 0) {
                throw new Exception('Invalid product name or quantity');
            }

            // Check current stock by product name
            $stmt = $conn->prepare("SELECT quantity FROM product WHERE product_name = ?");
            $stmt->bind_param("s", $product_name);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();

            if ($result->num_rows === 0) {
                throw new Exception("Product '$product_name' not found in stock");
            }

            $row = $result->fetch_assoc();
            $current_qty = (int)$row['quantity'];

            if ($current_qty < $ordered_qty) {
                throw new Exception("Insufficient stock for product '$product_name'");
            }

            // Deduct stock
            $new_qty = $current_qty - $ordered_qty;
            $stmt = $conn->prepare("UPDATE product SET quantity = ? WHERE product_name = ?");
            $stmt->bind_param("is", $new_qty, $product_name);
            if (!$stmt->execute()) {
                $stmt->close();
                throw new Exception("Failed to update stock for product '$product_name'");
            }
            $stmt->close();
        }

        // Insert the order after stock deductions succeed
        $order_time = date('Y-m-d H:i:s');
        $status = 'pending';

        if ($order_type === 'ROOM') {
    $table_number = null;
} else {
    $room_number = null;
}

        $stmt = $conn->prepare("INSERT INTO order_receipts 
(table_number, room_number, waiter_name, order_items, order_time, status, order_type) 
VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param(
    "sssssss",
    $table_number,
    $room_number,
    $waiter_name,
    $order_items,
    $order_time,
    $status,
    $order_type
);
        if (!$stmt->execute()) {
            $stmt->close();
            throw new Exception('Failed to save order: ' . $stmt->error);
        }

        $receipt_id = $stmt->insert_id;
        $stmt->close();

        // Commit transaction
        $conn->commit();

        echo json_encode(['success' => true, 'receipt_id' => $receipt_id]);

    } catch (Exception $e) {
        // Rollback on error
        $conn->rollback();

        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }

    $conn->close();

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Invalid request']);
}
?>
