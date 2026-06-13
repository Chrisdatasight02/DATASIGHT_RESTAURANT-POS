<?php
session_start();
include("db_conn/db.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>DATASIGHT SOLUTIONS - Product Sales Progress</title>
<?php include("includes/cdn_links_and_local_libs.php"); ?>
<style>
body { background-color:#f5f5f5; }
.report-title {
    font-size: 25px;
    color: white;
    background-color: #008000;
    padding: 5px 10px;
    border-radius: 5px;
}
.table thead {
    background-color: #008000;
    color: white;
}
</style>
</head>

<body>
<div class="d-flex" id="wrapper">
<?php include("includes/side_bar.php"); ?>
<div id="page-content-wrapper">
<?php include("includes/nav_bar.php"); ?>

<div class="container">
<div style="background-color:white; padding:15px;">
<p style="font-weight:bold; color:blue;">WELCOME : <?php echo $_SESSION["userName"]; ?></p>

<form method="post">
<div class="row" style="background-color:grey; padding:10px 0 20px;">
    <div class="col">
        <label style="color:white; font-weight:bold;">Select Date</label>
        <input type="date" class="form-control" name="startDate" required onkeydown="return false">
    </div>
    <div class="col" style="padding-top:25px;">
        <button class="btn btn-success" name="search">Search</button>
    </div>
</div>
</form>

<br>
<p class="report-title fa fa-user">&nbsp;REPORT</p>
<br>
<?php
if (isset($_POST['search'])) {
    $selected_date = $_POST['startDate'];

    // get shift id
    $shift_q = mysqli_query($conn, "SELECT id FROM shifts_tracking WHERE shift_date='$selected_date'");
    $shift = mysqli_fetch_assoc($shift_q);
    $shift_id = $shift ? $shift['id'] : 0;

    $sql = "
        SELECT order_items 
        FROM order_receipts 
        WHERE status='cleared' 
          AND DATE(order_time)='$selected_date'
    ";
    $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));

    $products = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $items = json_decode($row['order_items'], true);
        if (is_array($items)) {
            foreach ($items as $item) {
                $name = $item['name'];
                $qty = (float)$item['quantity'];
                $price = (float)$item['price'];
                $total = $qty * $price;
                $product_key = isset($item['id']) ? $item['id'] : null;

                if (!isset($products[$name])) {
                    $products[$name] = [
                        'qty_sold' => 0,
                        'total_sale' => 0,
                        'product_primary_key' => $product_key,
                        'price' => $price
                    ];
                }
                $products[$name]['qty_sold'] += $qty;
                $products[$name]['total_sale'] += $total;
            }
        }
    }

    if (count($products) > 0) {
        // ✅ Export buttons
        echo "<div class='mb-3'>
                <button id='exportPDF' class='btn btn-danger'>Export PDF</button>
                <button id='exportExcel' class='btn btn-success'>Export Excel</button>
              </div>";

        echo "<table class='table table-bordered table-striped' id='salesTable'>";
        echo "<thead>
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Opening Stock</th>
                    <th>Received</th>
                    <th>Total</th>
                    <th>Quantity Sold</th>
                    <th>Balance (Actual Stock)</th>
                    <th>Total Sale (Ksh)</th>
                </tr>
              </thead>
              <tbody>";

        $num = 0;
        $grand_total = 0;

        foreach ($products as $name => $data) {
            $num++;
            $qty_sold = $data['qty_sold'];
            $total_sale = $data['total_sale'];
            $grand_total += $total_sale;
            $product_key = $data['product_primary_key'];

            // default values
            $opening_stock = 0;
            $received = 0;
            $actual_stock = 0;

            // 1️⃣ Get opening stock from opening_stock table
            if ($shift_id) {
                if ($product_key) {
                    $os_q = mysqli_query($conn, "
                        SELECT quantity 
                        FROM opening_stock 
                        WHERE shift_id='$shift_id' 
                          AND product_primary_key='$product_key'
                        LIMIT 1
                    ");
                } 
                if (!$product_key || mysqli_num_rows($os_q) == 0) {
                    $safe_name = mysqli_real_escape_string($conn, $name);
                    $os_q = mysqli_query($conn, "
                        SELECT os.quantity 
                        FROM opening_stock os
                        JOIN product p ON os.product_primary_key=p.id
                        WHERE os.shift_id='$shift_id' AND p.product_name='$safe_name'
                        LIMIT 1
                    ");
                }
                if ($os_row = mysqli_fetch_assoc($os_q)) {
                    $opening_stock = (float)$os_row['quantity'];
                }
            }

            // 2️⃣ Get received stock from sales_item_receive
            if ($product_key) {
                $rs_q = mysqli_query($conn, "
                    SELECT SUM(qty) AS received_qty 
                    FROM sales_item_receive 
                    WHERE my_date='$selected_date' 
                      AND product_primary_key='$product_key'
                ");
            } 
            if ((!$product_key || mysqli_num_rows($rs_q) == 0) && isset($safe_name)) {
                $rs_q = mysqli_query($conn, "
                    SELECT SUM(r.qty) AS received_qty
                    FROM sales_item_receive r
                    JOIN product p ON r.product_primary_key=p.id
                    WHERE r.my_date='$selected_date' AND p.product_name='$safe_name'
                ");
            }
            if ($rs_row = mysqli_fetch_assoc($rs_q)) {
                $received = (float)$rs_row['received_qty'];
            }

            // 3️⃣ Get actual stock from product table
            $cs_q = mysqli_query($conn, "SELECT quantity FROM product WHERE product_name='$safe_name' LIMIT 1");
            if ($cs_row = mysqli_fetch_assoc($cs_q)) {
                $actual_stock = (float)$cs_row['quantity'];
            }

            // Compute totals
            $total_stock = $opening_stock + $received;
            $balance_calculated = $total_stock - $qty_sold;

            echo "<tr>
                    <td>$num</td>
                    <td>$name</td>
                    <td>".number_format($opening_stock)."</td>
                    <td>".number_format($received)."</td>
                    <td>".number_format($total_stock)."</td>
                    <td>".number_format($qty_sold)."</td>
                    <td>".number_format($actual_stock)."</td>
                    <td>".number_format($total_sale, 2)."</td>
                  </tr>";
        }

        // Add grand total row to table for export
        echo "<tr>
                <td colspan='7' style='text-align:right; font-weight:bold;'>TOTAL</td>
                <td style='font-weight:bold;'>".number_format($grand_total, 2)."</td>
              </tr>";

        echo "</tbody></table>";

        echo "<h2 align='right' style='color:blue; font-weight:bold;'>TOTAL : " . number_format($grand_total, 2) . "</h2>";

        // ✅ Add export JS libraries and script
        ?>
        <!-- CDN Libraries -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

        <script>
        document.getElementById('exportPDF').addEventListener('click', function() {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            doc.text("Product Sales Report", 14, 20);
            doc.autoTable({ 
                html: '#salesTable',
                startY: 30,
                headStyles: { fillColor: [0, 128, 0] },
                theme: 'grid'
            });
            doc.save('sales_report_<?php echo $selected_date; ?>.pdf');
        });

        document.getElementById('exportExcel').addEventListener('click', function() {
            var table = document.querySelector('#salesTable');
            var wb = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });
            XLSX.writeFile(wb, 'sales_report_<?php echo $selected_date; ?>.xlsx');
        });
        </script>
        <?php
    } else {
        echo "<p style='color:red; font-weight:bold;'>No cleared sales found for this date.</p>";
    }

    mysqli_close($conn);
}
?>

</div>
</div>
</div>
</div>




</body>
</html>
