<?php
session_start();
date_default_timezone_set('Africa/Nairobi'); // ✅ ensure correct local time

$conn = new mysqli("localhost", "multidos_hotel_datasight", "U8Qpv7NuSqnVWZLbjMvu", "multidos_hotel_datasight");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$receiptId = intval($_GET['receipt_id'] ?? 0);
$copyType  = $_GET['copy'] ?? ''; // 'bar' prints one copy, default prints 2

if ($receiptId <= 0) {
    $latest = $conn->query("SELECT id FROM order_receipts ORDER BY id DESC LIMIT 1");
    if ($latest && $latest->num_rows > 0) $receiptId = intval($latest->fetch_assoc()['id']);
    else die("No receipts found.");
}

$sql = "SELECT * FROM order_receipts WHERE id = $receiptId";
$result = $conn->query($sql);
if ($result->num_rows === 0) die("Receipt not found.");
$row = $result->fetch_assoc();

$tableNumber  = htmlspecialchars($row['table_number']);
$roomNumber   = htmlspecialchars($row['room_number'] ?? 'N/A');
$waiterName   = htmlspecialchars($row['waiter_name']);
$cashierName  = htmlspecialchars($_SESSION['cashier_name'] ?? $row['cashier_name'] ?? 'N/A');
$status       = ucfirst($row['status']);
$paymentMode  = htmlspecialchars($row['payment_mode'] ?? 'N/A');
$items        = json_decode($row['order_items'], true);

$orderType    = htmlspecialchars($row['order_type'] ?? 'TABLE'); // ✅ ADD THIS

// ✅ Always use current exact time when printing
$orderTime = date('Y-m-d H:i:s');

$grandTotal = 0;
if (is_array($items)) {
    foreach ($items as $item) {
        $grandTotal += intval($item['quantity'] ?? 1) * floatval($item['price'] ?? 0);
    }
}
function renderReceipt($label, $receiptId, $tableNumber, $roomNumber, $waiterName, $cashierName, $items, $grandTotal, $status, $orderTime, $paymentMode, $orderType){
    ob_start(); ?>
    
    <div class="receipt">
        <div class="center">
            <strong>DATASIGHT SOLUTIONS</strong><br>
            CONTACT: +254715229634<br>
            KENYA : KENYA<br>
            PIN: <br>
            PAYBILL: <br>
            ACC/NO: 
            <hr>
            <strong><?= $label ?></strong><br>
        </div>

        <p>
            Receipt #: <?= $receiptId ?><br>
            Table: <?= $tableNumber ?><br>
            Order Type: <?= strtoupper($orderType) ?><br>
            Waiter: <?= $waiterName ?><br>
            Payment Mode: <?= $paymentMode ?><br>
            Cleared by: <?= $cashierName ?><br>
            Status: <?= $status ?><br>
            Time: <?= $orderTime ?>
        </p>

        <table border="1" cellspacing="0">
            <thead>
                <tr><th>Product</th><th>Qty</th><th>Total</th></tr>
            </thead>
            <tbody>
            <?php foreach ($items as $item):
                $product = htmlspecialchars($item['product_name'] ?? $item['name'] ?? 'N/A');
                $qty = intval($item['quantity'] ?? 1);
                $price = floatval($item['price'] ?? 0);
                $total = $qty * $price;
            ?>
            <tr>
                <td><?= $product ?></td>
                <td><?= $qty ?></td>
                <td><?= number_format($total, 2) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <p><strong>Total: Ksh <?= number_format($grandTotal, 2) ?></strong></p>
        <i>VAT INCLUSIVE</i>

        <div class="center"><hr><em>Thank you for dining with us!</em></div>
    </div>

    <?php 
    return ob_get_clean();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt #<?= $receiptId ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; }
        .receipt { width:300px; margin:0 auto; padding:10px; box-sizing:border-box; }
        .center { text-align:center; }
        table { width:100%; font-size:14px; border-collapse: collapse; }
        th, td { padding:4px; text-align:left; border:1px solid #000; }
        hr { border-top:1px dashed #000; }
        @media print { @page { margin:0; } .page-break { page-break-after:always; } }
    </style>
</head>
<body>
<?php
if ($copyType === 'bar') {
    // Bar: single copy
    echo renderReceipt(
        'CUSTOMER COPY',
        $receiptId,
        $tableNumber,
        $roomNumber,   // ✅ ADD THIS
        $waiterName,
        $cashierName,
        $items,
        $grandTotal,
        $status,
        $orderTime,
        $paymentMode,
        $orderType
    );
} else {
    // Kitchen: print 2 copies

    echo '<div class="page-break"></div>';

    echo renderReceipt(
        'CASHIER COPY',
        $receiptId,
        $tableNumber,
        $roomNumber,   // ✅ ADD THIS TOO
        $waiterName,
        $cashierName,
        $items,
        $grandTotal,
        $status,
        $orderTime,
        $paymentMode,
        $orderType
    );
}
?>
<script>
window.onload = function() {
    if (window.print) {
        window.print();
        setTimeout(function() {
            window.close();
        }, 1000); // closes window 1 second after printing
    }
};
</script>

</body>
</html>
