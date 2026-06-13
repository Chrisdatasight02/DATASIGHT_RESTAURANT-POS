<?php
header('Content-Type: application/json');
session_start();
include("db_conn/db.php");

// Ensure required fields are provided
if (empty($_POST['receipt_id']) || empty($_POST['payment_mode'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing receipt ID or payment mode'
    ]);
    exit;
}

$receipt_id = intval($_POST['receipt_id']);
$payment_mode = trim($_POST['payment_mode']);

// Get cashier name from session or POST
if (!empty($_SESSION['userName'])) {
    $cashierName = $_SESSION['userName'];
} elseif (!empty($_POST['cashier_name'])) {
    $cashierName = $_POST['cashier_name'];
} else {
    $cashierName = '';
}

// ✅ Set correct timezone and get current time
date_default_timezone_set('Africa/Nairobi');
$current_time = date('Y-m-d H:i:s');

/* ✅ Minimal addition: handle unpaid (customer escaped) */
if (strtoupper($payment_mode) === 'UNPAID') {
    $stmt = $conn->prepare("
        UPDATE order_receipts
        SET status = 'unpaid',
            payment_mode = ?,
            cashier_name = ?,
            order_time = ?
        WHERE id = ?
    ");
    $stmt->bind_param('sssi', $payment_mode, $cashierName, $current_time, $receipt_id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Bill marked as unpaid ']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
    exit;
}

/* ✅ Original code for cleared bills, now with exact timestamp */
$stmt = $conn->prepare("
    UPDATE order_receipts
    SET status = 'cleared',
        payment_mode = ?,
        cashier_name = ?,
        order_time = ?
    WHERE id = ?
");
$stmt->bind_param('sssi', $payment_mode, $cashierName, $current_time, $receipt_id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Bill cleared successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
