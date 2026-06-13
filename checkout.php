<?php
include("db_conn/db.php");
header('Content-Type: application/json');

if (!isset($_POST['room_id'])) {
    echo json_encode([
        "success" => false,
        "message" => "room_id is required"
    ]);
    exit;
}

$room_id = intval($_POST['room_id']);

/* 1. GET ACTIVE BILL */
$stmt = $conn->prepare("
    SELECT * FROM billing 
    WHERE room_id = ? 
    AND payment_status != 'paid'
    ORDER BY id DESC 
    LIMIT 1
");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        "success" => false,
        "message" => "No active billing record found"
    ]);
    exit;
}

$bill = $result->fetch_assoc();

/* 2. CHECKOUT DATE */
$checkout_date = date('Y-m-d');

/* 3. CALCULATE NIGHTS */
$checkin = new DateTime($bill['checkin_date']);
$checkout = new DateTime($checkout_date);

$nights = $checkin->diff($checkout)->days;
if ($nights < 1) $nights = 1;

/* 4. CALCULATIONS */
$room_rate = floatval($bill['room_rate']);

$room_total = $room_rate * $nights;
$subtotal   = $room_total + floatval($bill['extras_total']);
$total      = $subtotal - floatval($bill['discount']);
$paid       = floatval($bill['paid']);
$balance    = $total - $paid;

/* 5. PAYMENT STATUS */
if ($balance <= 0) {
    $payment_status = "paid";
} elseif ($paid > 0) {
    $payment_status = "partial";
} else {
    $payment_status = "unpaid";
}

/* 6. UPDATE BILL */
$update = $conn->prepare("
    UPDATE billing
    SET 
        checkout_date = ?,
        nights = ?,
        room_total = ?,
        subtotal = ?,
        total = ?,
        balance = ?,
        payment_status = ?
    WHERE id = ?
");

$update->bind_param(
    "siddddsi",
    $checkout_date,
    $nights,
    $room_total,
    $subtotal,
    $total,
    $balance,
    $payment_status,
    $bill['id']
);

$update->execute();

/* 7. FREE ROOM */
$free = $conn->prepare("
    UPDATE rooms
    SET status = 'AVAILABLE'
    WHERE id = ?
");

$free->bind_param("i", $room_id);
$free->execute();

/* 8. RESPONSE */
echo json_encode([
    "success" => true,
    "message" => "Checkout successful",
    "bill_id" => $bill['id'],
    "nights" => $nights,
    "total" => $total,
    "balance" => $balance,
    "payment_status" => $payment_status
]);