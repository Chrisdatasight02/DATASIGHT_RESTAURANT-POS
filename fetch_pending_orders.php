<?php
$servername = "localhost";
$username = "multidos_hotel_datasight";
$password = "U8Qpv7NuSqnVWZLbjMvu";
$database = "multidos_hotel_datasight";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$tableFilter = isset($_GET['table']) ? $_GET['table'] : '';
$waiterFilter = isset($_GET['waiter']) ? $_GET['waiter'] : '';

$query = "SELECT * FROM order_receipts WHERE status = 'pending'";
if ($tableFilter !== '') {
    $query .= " AND table_number = '". $conn->real_escape_string($tableFilter) ."'";
}
if ($waiterFilter !== '') {
    $query .= " AND waiter_name = '". $conn->real_escape_string($waiterFilter) ."'";
}
$query .= " ORDER BY id DESC";

$result = $conn->query($query);

if ($result->num_rows === 0) {
    echo "<p class='text-danger'>No pending orders found.</p>";
} else {
    echo "<table class='table table-bordered'>";
    echo "<thead class='thead-dark'>
            <tr>
                <th>Receipt #</th>
                <th>Table</th>
                <th>Product(s)</th>
                <th>Waiter</th>
                <th>Grand Total</th>
                <th>Actions</th>
            </tr>
          </thead><tbody>";

    $allReceiptsTotal = 0; // Track total of ALL receipts

    while ($row = $result->fetch_assoc()) {
        $receiptId = $row['id'];
        $tableNumber = htmlspecialchars($row['table_number']);
        $waiterName = htmlspecialchars($row['waiter_name']);

        $rawItems = $row['order_items'];
        $decodedItems = json_decode($rawItems, true);

        $productList = '';
        $grandTotal = 0;
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decodedItems)) {
            $productList = "<span class='text-danger'>Invalid or empty</span>";
        } else {
            $productParts = [];
            foreach ($decodedItems as $item) {
                $name = $item['product_name'] ?? $item['product'] ?? $item['name'] ?? 'N/A';
                $qty  = isset($item['quantity']) ? intval($item['quantity']) : (isset($item['qty']) ? intval($item['qty']) : 1);
                $price = isset($item['price']) ? floatval($item['price']) : 0;
                $total = $qty * $price;
                $grandTotal += $total;
                $productParts[] = htmlspecialchars($name) . " x" . $qty . " = " . number_format($total, 2);
            }
            $productList = implode(", ", $productParts);
        }

        $allReceiptsTotal += $grandTotal; // add to global total

        echo "<tr>";
        echo "<td>{$receiptId}</td>";
        echo "<td>{$tableNumber}</td>";
        echo "<td>{$productList}</td>";
        echo "<td>{$waiterName}</td>";
        echo "<td><b>" . number_format($grandTotal, 2) . "</b></td>";
        echo "<td>
                <button class='btn btn-sm btn-primary' onclick='printReceipt({$receiptId})'>Print</button>
                <button class='btn btn-sm btn-success' onclick='clearBill({$receiptId})'>Clear Bill</button>
                <button class='btn btn-sm btn-danger' onclick='cancelBill({$receiptId})'>Cancel Bill</button>
              </td>";
        echo "</tr>";
    }

    // Show final row with SUM of all receipts
    echo "<tr class='table-secondary'>
            <td colspan='4' class='text-right'><b>Total of All Receipts:</b></td>
            <td colspan='2'><b>" . number_format($allReceiptsTotal, 2) . "</b></td>
          </tr>";

    echo "</tbody></table>";
}
$conn->close();
?>

<script>
function cancelBill(receiptId) {
    if (!confirm("Are you sure you want to cancel this bill?")) return;

    fetch("cancel_bill.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "receipt_id=" + receiptId
    })
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        if (data.status === "success") {
            location.reload(); // refresh table
        }
    })
    .catch(err => {
        alert("Error: " + err);
    });
}
</script>

