<?php
// print_receipt.php

$servername = "localhost";
$username = "root";
$password = "";
$database = "hotel_datasight";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['receipt_number'])) {
    echo "No receipt number provided.";
    exit;
}

$receiptNumber = mysqli_real_escape_string($conn, $_GET['receipt_number']);

// Fetch from order_sales
$sql = "SELECT * FROM order_sales WHERE receipt_number = '$receiptNumber'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Receipt not found.";
    exit;
}

$row = $result->fetch_assoc();
$tableNumber = $row['table_number'];
$waiterName = $row['waiter_name'];
$orderItems = json_decode($row['items'], true);
$orderTime = $row['sale_time'];
$total = $row['total'];
$receiptNo = $row['receipt_number'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: auto;
        }
        .center {
            text-align: center;
        }
        .receipt {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
        }
        .items td {
            padding: 4px 0;
        }
    </style>
</head>
<body>
    <div class="center">
        <h3>DATASIGHT SOLUTIONS</h3>
        <p>KENYA<br>KENYA : <br>CONTACT: +254715229634</p>
         <p>PIN: </p>
         <p>PAYBILL: </p>
          <p>ACC/NO: </p>
        <div class="receipt">
            <p>Date: <?= date("Y-m-d", strtotime($orderTime)) ?><br>
               Time: <?= date("h:i A", strtotime($orderTime)) ?><br>
               TABLE NO: <?= $tableNumber ?><br>
               Receipt No: <?= $receiptNo ?><br>
               Waiter: <?= $waiterName ?></p>
        </div>

        <table width="100%" class="items">
            <thead>
                <tr><th>#</th><th>Name</th><th>QTY</th><th>Price</th><th>Total</th></tr>
            </thead>
            <tbody>
                <?php
                $count = 1;
                foreach ($orderItems as $item) {
                    $name = $item['product_name'] ?? 'Item';
                    $qty = $item['quantity'] ?? 0;
                    $price = $item['price'] ?? 0;
                    $lineTotal = $price * $qty;
                    echo "<tr>
                            <td>$count</td>
                            <td>$name</td>
                            <td>$qty</td>
                            <td>$price</td>
                            <td>$lineTotal</td>
                        </tr>";
                    $count++;
                }
                ?>
            </tbody>
        </table>
        <hr>
        <h4>Total: Ksh <?= number_format($total, 2) ?></h4>
    </div>
    <script>
        window.onload = () => window.print();
    </script>
</body>
</html>
