<?php
session_start();
include("db_conn/db.php");

// Check user session
$MY_CKECKS = $_SESSION['userRole'] ?? '';
$MY_ROLE = "ADMIN";
$DOCTOR_NAME = $_SESSION['userName'] ?? '';

if (!isset($_SESSION['userName'])) {
  header("Location: login/index.php");
  exit;
}

// DB connection
$servername = "localhost";
$username = "multidos_hotel_datasight";
$password = "U8Qpv7NuSqnVWZLbjMvu";
$dbname = "multidos_hotel_datasight";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$conn->set_charset("utf8mb4");

// Date filters
$startDate = $_GET['start_date'] ?? date('Y-m-d');
$endDate = $_GET['end_date'] ?? date('Y-m-d');

// Bill status filter
$billStatus = $_GET['status'] ?? 'cleared'; // default to cleared
$allowedStatuses = ['cleared', 'unpaid', 'both'];
if (!in_array($billStatus, $allowedStatuses)) {
    $billStatus = 'cleared';
}

// Query receipts
$sql = "SELECT id, order_items, order_time, payment_mode, buying_price, status
        FROM order_receipts
        WHERE DATE(order_time) BETWEEN ? AND ?";

// Filter for cleared/unpaid if selected
if ($billStatus === 'cleared') {
    $sql .= " AND LOWER(TRIM(status)) IN ('cleared', 'paid')";
} elseif ($billStatus === 'unpaid') {
    $sql .= " AND LOWER(TRIM(status)) IN ('unpaid', 'uncleared', 'pending')";
}

// ALWAYS exclude cancelled/voided/deleted
$sql .= " AND LOWER(TRIM(status)) NOT IN ('cancelled','canceled','cancel','void','deleted')";

$sql .= " ORDER BY order_time DESC";

// Prepare and execute query
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

// Prepare product lookup statement
$prodLookupStmt = $conn->prepare("SELECT price_cost FROM product WHERE product_name = ? LIMIT 1");

$sales = [];
$total_sales = 0.0;      // paid totals
$total_cost = 0.0;
$total_unpaid = 0.0;     // unpaid total sales

// Process each order
while ($order = $result->fetch_assoc()) {
    $items = [];
    if (!empty($order['order_items'])) {
        $decoded = json_decode($order['order_items'], true);
        if (is_array($decoded)) $items = $decoded;
    }
    if (empty($items)) continue;

    $total_qty = 0;
    foreach ($items as $it) {
        $total_qty += (int)($it['quantity'] ?? 0);
    }

    $qty_for_cost_division = $total_qty > 0 ? $total_qty : 1;
    $receipt_buying_price = (float)($order['buying_price'] ?? 0);
    $cost_per_qty_from_receipt = $receipt_buying_price / $qty_for_cost_division;

    // Process each item in the order
    foreach ($items as $item) {
        $prod_name = trim($item['product_name'] ?? $item['name'] ?? 'Unknown');
        $qty = (int)($item['quantity'] ?? 0);
        $sp_unit = (float)($item['price'] ?? 0);

        // Determine unit cost
        $unit_cost = 0.0;
        if (isset($item['buying_price']) && (float)$item['buying_price'] > 0) {
            $unit_cost = (float)$item['buying_price'];
        } elseif ($receipt_buying_price > 0) {
            $unit_cost = $cost_per_qty_from_receipt;
        } else {
            $prodLookupStmt->bind_param("s", $prod_name);
            $prodLookupStmt->execute();
            $res = $prodLookupStmt->get_result();
            if ($res && $res->num_rows > 0) {
                $rowc = $res->fetch_assoc();
                $unit_cost = (float)$rowc['price_cost'];
            }
            if ($res) $res->free();
        }

        // Calculate totals
        $selling_total = $qty * $sp_unit;
        $cost_total = $qty * $unit_cost;

        // Initialize product data if not already set
        if (!isset($sales[$prod_name])) {
            $sales[$prod_name] = [
                'qty' => 0,
                'total_sales' => 0.0,
                'total_cost' => 0.0,
                'payment_modes' => [],
                'bill_statuses' => []
            ];
        }

        // Add data to the sales array
        $sales[$prod_name]['qty'] += $qty;
        $sales[$prod_name]['total_sales'] += $selling_total;
        $sales[$prod_name]['total_cost'] += $cost_total;

        // Handle payment modes and bill statuses
        $pm = $order['payment_mode'] ?? 'N/A';
        if ($pm !== '' && !in_array($pm, $sales[$prod_name]['payment_modes'], true)) {
            $sales[$prod_name]['payment_modes'][] = $pm;
        }

        $sales[$prod_name]['bill_statuses'][] = strtolower(trim($order['status'] ?? 'N/A'));

        // Add to totals based on bill status
        $status_lower = strtolower(trim($order['status'] ?? ''));

        if (in_array($status_lower, ['cleared', 'paid'])) {
            $total_sales += $selling_total;
            $total_cost += $cost_total;
        } elseif (in_array($status_lower, ['unpaid', 'uncleared', 'pending'])) {
            $total_unpaid += $selling_total;
        }
    }
}

$total_profit = $total_sales - $total_cost;
$grand_margin_pct = $total_sales > 0 ? ($total_profit / $total_sales) * 100 : 0.0;

$prodLookupStmt->close();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sales Report from <?= htmlspecialchars($startDate) ?> to <?= htmlspecialchars($endDate) ?></title>
    <?php include("includes/cdn_links_and_local_libs.php"); ?>

    <style>
        body { font-family: Arial, sans-serif; background: #e6f0e6; color: #1a3e1a; margin: 20px; }
        h2 { text-align: center; margin-bottom: 12px; }
        form { max-width: 700px; margin: 0 auto 18px; display:flex; gap:8px; justify-content:center; flex-wrap:wrap; }
        input[type="date"], select { padding:6px; border-radius:4px; border:1px solid #4caf50; }
        button[type="submit"] { background:#4caf50; color:#fff; border:none; padding:8px 14px; border-radius:5px; cursor:pointer; }
        table { width:100%; max-width:800px; margin: 12px auto 18px; border-collapse:collapse; background:#fff; border-radius:6px; overflow:hidden; }
        th, td { padding:10px; border:1px solid #c2d6c2; text-align:center; }
        thead { background:#4caf50; color:#fff; }
        tbody tr:nth-child(even) { background:#f1f9f1; }
        .totals { max-width:800px; margin: 0 auto 12px; text-align:right; font-weight:700; color:#2e6b2e; }
        .buttons-container { max-width:800px; margin: 0 auto 20px; text-align:right; }
        .buttons-container button { background:#4caf50; color:white; border:none; padding:8px 14px; border-radius:6px; margin-left:8px; cursor:pointer; }
        @media (max-width:650px) { form { flex-direction:column; align-items:stretch; } .buttons-container{ text-align:center } }
        .unpaid-bill { background-color: #ffe6e6 !important; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    <?php include("includes/side_bar.php"); ?>  
    <div id="page-content-wrapper">
        <?php include("includes/nav_bar.php"); ?> 
        <div class="container-fluid">
            <div class="container text-right">
                <p><b>Welcome : <?= htmlspecialchars($_SESSION['userName']) ?></b></p>
            </div>

            <h2> SUMMERGREEN GARDEN SALES REPORT BY PRODUCT </h2>

            <form method="get" action="">
                <label for="start_date">Start:</label>
                <input type="date" id="start_date" name="start_date" required value="<?= htmlspecialchars($startDate) ?>" />
                <label for="end_date">End:</label>
                <input type="date" id="end_date" name="end_date" required value="<?= htmlspecialchars($endDate) ?>" />
                <label for="status">Bill Status:</label>
                <select id="status" name="status">
                    <option value="cleared" <?= $billStatus === 'cleared' ? 'selected' : '' ?>>Cleared</option>
                    <option value="unpaid" <?= $billStatus === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                    <option value="both" <?= $billStatus === 'both' ? 'selected' : '' ?>>Both</option>
                </select>
                <button type="submit">Filter</button>
            </form>

            <table id="salesTable" role="table" aria-label="Sales data table">
                <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Buying Cost (Ksh)</th>
                    <th>Selling (Ksh)</th>
                    <th>Profit (Ksh)</th>
                    <th>Margin %</th>
                    <th>Payment Mode(s)</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($sales) > 0): ?>
                    <?php foreach ($sales as $prod => $data):
                        $profit = $data['total_sales'] - $data['total_cost'];
                        $marginPct = $data['total_sales'] > 0 ? ($profit / $data['total_sales']) * 100 : 0.0;
                        $rowClass = in_array('unpaid', $data['bill_statuses']) ? 'unpaid-bill' : '';
                    ?>
                        <tr class="<?= $rowClass ?>">
                            <td><?= htmlspecialchars($prod) ?></td>
                            <td><?= (int)$data['qty'] ?></td>
                            <td><?= number_format($data['total_cost'], 2) ?></td>
                            <td><?= number_format($data['total_sales'], 2) ?></td>
                            <td><?= number_format($profit, 2) ?></td>
                            <td><?= number_format($marginPct, 2) ?>%</td>
                            <td><?= htmlspecialchars(implode(", ", $data['payment_modes'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7">No sales data found for the selected date range.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>

            <div class="totals">
                Period: <?= htmlspecialchars($startDate) ?> — <?= htmlspecialchars($endDate) ?><br />
                <strong>Total Unpaid Bills: Ksh <?= number_format($total_unpaid, 2) ?></strong><br />
                Total Sales (Paid): Ksh <?= number_format($total_sales, 2) ?><br />
                Total Cost: Ksh <?= number_format($total_cost, 2) ?><br />
                Profit: Ksh <?= number_format($total_profit, 2) ?><br />
                Margin: <?= number_format($grand_margin_pct, 2) ?>%
            </div>

            <div class="buttons-container">
                <button onclick="exportPDF()">Export to PDF</button>
                <button onclick="exportExcel()">Export to Excel</button>
            </div>

            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

            <script>
                function exportPDF() {
                    const { jsPDF } = window.jspdf;
                    const doc = new jsPDF({ orientation: 'p', unit: 'pt' });

                    doc.setFontSize(18);
                    doc.setFont("helvetica", "bold");
                    doc.text("SUMMERGREEN GARDEN SALES REPORT BY PRODUCT", 40, 40);

                    doc.setFontSize(12);
                    doc.setFont("helvetica", "normal");
                    doc.text("Period: <?= htmlspecialchars($startDate) ?> to <?= htmlspecialchars($endDate) ?>", 40, 65);

                    const headers = [["Product","Qty","Buying Cost (Ksh)","Selling (Ksh)","Profit (Ksh)","Margin %","Payment Modes"]];
                    const body = [];
                    document.querySelectorAll("#salesTable tbody tr").forEach(tr => {
                        const tds = Array.from(tr.querySelectorAll("td")).map(td => td.innerText);
                        if (tds.length) body.push(tds);
                    });

                    doc.autoTable({
                        startY: 85,
                        head: headers,
                        body: body,
                        styles: { fontSize: 11, cellPadding: 4 },
                        headStyles: { fillColor: [76, 175, 80], textColor: 255, fontSize: 13, fontStyle: 'bold' },
                        margin: { left: 40, right: 40 }
                    });

                    const endY = doc.lastAutoTable ? doc.lastAutoTable.finalY : 85;
                    doc.setFontSize(12);
                    doc.setFont("helvetica", "bold");
                    doc.text(
                        `Total Unpaid: Ksh <?= number_format($total_unpaid, 2) ?>   |   Total Sales (Paid): Ksh <?= number_format($total_sales, 2) ?>   |   Profit: Ksh <?= number_format($total_profit, 2) ?>   |   Margin: <?= number_format($grand_margin_pct, 2) ?>%`,
                        40,
                        endY + 30
                    );

                    doc.save('sales_report_by_product.pdf');
                }

                function exportExcel() {
                    var table = document.getElementById('salesTable');
                    var wb = XLSX.utils.table_to_book(table, { sheet: "Sales by Product" });
                    var wsData = [
                        ["SUMMERGREEN GARDEN SALES REPORT BY PRODUCT"],
                        ["Period", "<?= htmlspecialchars($startDate) ?> to <?= htmlspecialchars($endDate) ?>"],
                        [],
                        ["Total Unpaid Bills (Ksh)", "<?= number_format($total_unpaid, 2, '.', '') ?>"],
                        ["Total Sales (Paid) (Ksh)", "<?= number_format($total_sales, 2, '.', '') ?>"],
                        ["Total Cost (Ksh)", "<?= number_format($total_cost, 2, '.', '') ?>"],
                        ["Profit (Ksh)", "<?= number_format($total_profit, 2, '.', '') ?>"],
                        ["Margin (%)", "<?= number_format($grand_margin_pct, 2, '.', '') ?>"]
                    ];
                    var ws = XLSX.utils.aoa_to_sheet(wsData);
                    XLSX.utils.book_append_sheet(wb, ws, "Summary");
                    XLSX.writeFile(wb, 'sales_report_by_product.xlsx');
                }
            </script>
        </div>
    </div>
</div>





	



<script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>
  
 
  <script>

$(document).ready(function(){
    
       //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
 $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************

// Datatables initialization
 $("#mytable").DataTable();
    // $("#mytable").DataTable({
    //     dom: 'Bfrtip',
    //     buttons: [
    //           {
    //           extend:   'excelHtml5',
    //           text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-dark'
    //         },
    //          {
    //           extend:   'pdfHtml5',
    //           text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-success'
    //         },
    //          {
    //           extend:   'print',
    //           text:     'Print&nbsp;<i class="fa fa-print"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-secondary'
    //         },
    //         {
    //           extend:   'copyHtml5',
    //           text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-info'
    //         },
    //     ],
    // });
    // Datatables initialization End

    // calculate_stock_value();
    
    
    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New Expense").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });

    $('#save').click(function(){

      if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Expense is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
      else if($('#amount').val().trim()==""){
        $('#amount').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

     
      else{
            $.ajax({
                url:"processing_pos/add_expense.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="Expense Added!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|1000'
            });



                      
                      // resetting();

                }
            });

  }

    });




$(document).on('click', '.EditHandler', function(){
    var expense_id = $(this).attr("id");

     $.ajax({
                url:"processing_pos/edit_expense.php",
                method: "post",
                data:{expense_id:expense_id},  
                dataType:"json",
                success:function(data){
                  console.log("data");
                    
                  $('#expenseName').val(data.name).css('font-weight','bold');  
                    $('#amount').val(data.amount).css('font-weight','bold');
                    $('#expense_id').val(data.id).css('font-weight','bold');

                   
                    $('#save').hide();
                    $('#update').show();
                    // $('#add_quantity_2').show();
                    $('#exampleModalLabel').text("Update Product").css('font-weight','bold');
                    $('#productModal').modal('show');
                    
                    

                }
            });


  });





$(document).on('click', '#update', function(){

    if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'Expense is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#amount').val().trim()==""){
        $('#amount').val("");
        $.alert({
            title:'Sorry !',
            content: 'Amount is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

 
      else{
     $.ajax({
        url:"processing_pos/update_expense.php",
        method: "post",
        data:$('form').serialize(),
        dataType: "text",
        success: function(data){
console.log(data);
          var x="Updated successfully!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|2000'
            });
                      
                  

                  $('#save').show();
                        $('#update').hide();
                        $('#add_quantity').hide();
                       location.reload();
        }
      });
    }
  });




  $(document).on('click', '.deleteHandler', function(){
var expense_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to delete?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing_pos/delete_expense.php",
                method: "post",
                data:{expense_id:expense_id},  
                dataType:"text",
                success:function(data){
                    location.reload();
                  
                    // resetting();
                    $('#save').show();
                    $('#update').hide();
                    

                }
            });

        },
        no:function(){

        }
      }

    });
    
    
  });


$('#reset').click(function(){
            location.reload();
                  
                    $('#save').text("Save");
                    $('#save').show();
                    $('#update').hide();
                   
                    

});


function calculate_stock_value(){

            $.ajax({
                url:"processing_pos/stock_value.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
               console.log(data);
               
             // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                const numberFormatter=new Intl.NumberFormat('en-us',{
                    style:'currency',
                    currency:'KES',
                });
              document.getElementById("val").innerHTML = "Stock Value = " + numberFormatter.format(data);
                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED END

                }
            });


            
            
}

 
 // Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });


    });
  </script>

</body>
</html>
