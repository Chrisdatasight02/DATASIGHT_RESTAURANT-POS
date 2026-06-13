<?php
// Connect to DB
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "summergreen";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Default date range = today
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Prepare and bind
$stmt = $conn->prepare("
    SELECT 
        product_name,
        buying_price,
        selling_price,
        SUM(qty) as total_qty,
        SUM(qty * selling_price) as total_sales,
        SUM(qty * buying_price) as total_cost
    FROM sales_item
    WHERE bill_status = 'PAID' AND my_date BETWEEN ? AND ?
    GROUP BY product_name, buying_price, selling_price
    ORDER BY product_name
");
$stmt->bind_param("ss", $start_date, $end_date);
$stmt->execute();
$result = $stmt->get_result();

$total_sales_all = 0;
$total_cost_all = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Sales Report</title>

    <!-- jsPDF and AutoTable plugin for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

    <!-- SheetJS for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px;}
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center;}
        th { background-color: #f2f2f2;}
        button { padding: 10px 15px; margin-right: 10px; cursor: pointer; }
        label { margin-right: 10px; font-weight: bold; }
        input[type="date"] { padding: 5px; }
    </style>
</head>
<body>

<h2>SALES REPORT FROM <?php echo htmlspecialchars($start_date); ?> TO <?php echo htmlspecialchars($end_date); ?></h2>

<form method="get" style="margin-bottom:20px;">
    <label>Start Date:
        <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>" required>
    </label>
    <label>End Date:
        <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>" required>
    </label>
    <button type="submit">Filter</button>
</form>

<table id="salesTable">
    <thead>
        <tr>
            <th>PRODUCT</th>
            <th>QTY</th>
            <th>BP (Ksh)</th>
            <th>SP (Ksh)</th>
            <th>TOTAL (Ksh)</th>
            <th>PROFIT (Ksh)</th>
        </tr>
    </thead>
    <tbody>
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $product = htmlspecialchars($row['product_name']);
            $qty = (int)$row['total_qty'];
            $bp = (float)$row['buying_price'];
            $sp = (float)$row['selling_price'];
            $total = (float)$row['total_sales'];
            $cost = (float)$row['total_cost'];
            $profit = $total - $cost;

            $total_sales_all += $total;
            $total_cost_all += $cost;

            echo "<tr>";
            echo "<td>{$product}</td>";
            echo "<td>{$qty}</td>";
            echo "<td>" . number_format($bp, 2) . "</td>";
            echo "<td>" . number_format($sp, 2) . "</td>";
            echo "<td>" . number_format($total, 2) . "</td>";
            echo "<td>" . number_format($profit, 2) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6'>No sales data found for the selected date range.</td></tr>";
    }
    ?>
    </tbody>
    <tfoot>
        <tr style="font-weight:bold; background:#eee;">
            <td>TOTAL SALES</td>
            <td></td>
            <td></td>
            <td></td>
            <td><?php echo number_format($total_sales_all, 2); ?></td>
            <td></td>
        </tr>
        <tr style="font-weight:bold; background:#eee;">
            <td>TOTAL COST</td>
            <td></td>
            <td></td>
            <td></td>
            <td><?php echo number_format($total_cost_all, 2); ?></td>
            <td></td>
        </tr>
        <tr style="font-weight:bold; background:#ddd;">
            <td>PROFIT MARGIN</td>
            <td></td>
            <td></td>
            <td></td>
            <td colspan="2"><?php
                $profit_margin = $total_sales_all - $total_cost_all;
                echo number_format($profit_margin, 2);
            ?></td>
        </tr>
    </tfoot>
</table>

<button onclick="exportPDF()">Export to PDF</button>
<button onclick="exportExcel()">Export to Excel</button>

<script>
    // Export PDF using jsPDF and AutoTable plugin
    function exportPDF() {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.text("Sales Report", 14, 20);
        doc.autoTable({ html: '#salesTable', startY: 30 });
        doc.save('sales_report.pdf');
    }

    // Export Excel using SheetJS
    function exportExcel() {
        var table = document.getElementById('salesTable');
        var wb = XLSX.utils.table_to_book(table, { sheet: "Sales Report" });
        XLSX.writeFile(wb, 'sales_report.xlsx');
    }
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
