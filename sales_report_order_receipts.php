<?php

date_default_timezone_set('Africa/Nairobi'); // ✅ set to your correct timezone
session_start();
include("db_conn/db.php");


if (!isset($_SESSION['userName'])) {
    header("Location: login/index.php");
    exit();
}

$MY_CKECKS   = $_SESSION['userRole'] ?? '';
$MY_ROLE     = "ADMIN";
$DOCTOR_NAME = $_SESSION['userName'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>DATASIGHT SOLUTIONS</title>

<?php include("includes/cdn_links_and_local_libs.php"); ?>  
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet" />

<!-- ✅ Highlight unpaid rows -->
<style>
.unpaid-row {
  background-color: #ffe6e6 !important;
}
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

<?php
// connect DB
$servername = "localhost";
$username = "multidos_hotel_datasight";
$password = "U8Qpv7NuSqnVWZLbjMvu";
$dbname = "multidos_hotel_datasight";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// ✅ Set MySQL session timezone to Nairobi
$conn->query("SET time_zone = '+03:00'");

// get date filters
$startDate = $_GET['start_date'] ?? date('Y-m-d');
$endDate   = $_GET['end_date'] ?? date('Y-m-d');

// ✅ Include both cleared and uncleared orders

$sql = "SELECT id, order_items, order_time, payment_mode, status, waiter_name
        FROM order_receipts 
        WHERE DATE(order_time) BETWEEN ? AND ?
        AND is_cancelled = 0
        ORDER BY order_time DESC";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $startDate, $endDate);
$stmt->execute();
$result = $stmt->get_result();

$sales = [];
$total_sales = 0;
$total_cost  = 0;
$total_qty   = 0;
$total_unpaid = 0; // ✅ track unpaid

while ($order = $result->fetch_assoc()) {
    $items = json_decode($order['order_items'], true);

    foreach ($items as $item) {
        $prod_name = $item['product_name'] ?? $item['name'] ?? 'Unknown';
        $qty = (int)($item['quantity'] ?? 0);
        $sp  = (float)($item['price'] ?? 0);
        $tp  = $qty * $sp;

        // Get cost price
        $prod_name_clean = $conn->real_escape_string($prod_name);
        $cost_sql = "SELECT price_cost FROM product WHERE product_name='$prod_name_clean' LIMIT 1";
        $cost_res = $conn->query($cost_sql);
        $cp = 0;
        if ($cost_res && $cost_res->num_rows > 0) {
            $row_cost = $cost_res->fetch_assoc();
            $cp = (float)$row_cost['price_cost'];
        }

        $bp = $qty * $cp;

        // ---------- PHP logic for cancelled bills ----------
        // Detect cancelled bills dynamically:
        $is_cancelled = false;

        // Example 1: total = 0 or quantity = 0
        if ($tp <= 0 || $qty <= 0) {
            $is_cancelled = true;
        }

        // Example 2: you can also define an array of cancelled IDs
        // ✅ Dynamic cancelled detection
$is_cancelled = false;

// If order marked explicitly cancelled or total/qty is zero
$status_lower = strtolower(trim($order['status'] ?? ''));
if (in_array($status_lower, ['cancelled', 'canceled', 'void']) || $tp <= 0 || $qty <= 0) {
    $is_cancelled = true;
}

        if ($is_cancelled) {
            $order['status'] = 'Cancelled';
            $order['payment_mode'] = 'CANCELLED';
        } else {
            $order['status'] = $order['status'] ?? '';
            $order['payment_mode'] = $order['payment_mode'] ?? '';
        }

        // Add to sales array
        $sales[] = [
            'receipt_id'    => $order['id'],
            'waiter_name'   => $order['waiter_name'] ?? 'N/A',
            'order_time'    => $order['order_time'],
            'product'       => $prod_name,
            'quantity'      => $qty,
            'buying_price'  => $bp,
            'selling_price' => $sp,
            'total'         => $tp,
            'payment_mode'  => $order['payment_mode'],
            'status'        => $order['status']
        ];

        // track totals only if not cancelled
        if (!$is_cancelled) {
            if (in_array(strtolower(trim($order['status'])), ['cleared', 'paid'])) {
                $total_sales += $tp;
                $total_cost  += $bp;
                $total_qty   += $qty;
            } elseif (in_array(strtolower(trim($order['status'])), ['unpaid', 'pending', 'uncleared']) || strtolower($order['payment_mode']) === 'unpaid') {
                $total_unpaid += $tp;
            }
        }
    }
}

// Cancelled bills are just displayed; no totals increment needed

// Ignore blank status completely



$total_profit = $total_sales - $total_cost;

// ✅ Current timestamp for report footer
$currentDateTime = date('Y-m-d H:i:s');

?>

<a href="expenses.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>

<div class="container">
  <h2>SALES REPORT BY ITEM</h2>

  <form method="get" action="" class="row g-3 align-items-center mb-4">
    <div class="col-auto">
      <label for="start_date" class="col-form-label">Start Date:</label>
    </div>
    <div class="col-auto">
      <input type="date" id="start_date" name="start_date" required class="form-control" value="<?= htmlspecialchars($startDate) ?>" />
    </div>
    <div class="col-auto">
      <label for="end_date" class="col-form-label">End Date:</label>
    </div>
    <div class="col-auto">
      <input type="date" id="end_date" name="end_date" required class="form-control" value="<?= htmlspecialchars($endDate) ?>" />
    </div>
    <div class="col-auto">
      <button type="submit" class="btn btn-primary">Filter</button>
    </div>
  </form>

  <table id="salesTable" class="display table table-striped table-bordered" style="width:100%">
    <thead>
      <tr>
        <th>Receipt ID</th>
        <th>Waiter</th>
        <th>Date & Time</th>
        <th>Product</th>
        <th>Quantity</th>
        <th>Buying Price (Ksh)</th>
        <th>Selling Price (Ksh)</th>
        <th>Total (Ksh)</th>
        <th>Payment Mode</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($sales)): ?>
        <?php foreach ($sales as $item): ?>
    <?php 
        $status_lower = strtolower(trim($item['status']));
        $row_class = '';

        if (in_array($status_lower, ['unpaid', 'uncleared', 'pending'])) {
            $row_class = 'unpaid-row';
        } elseif (in_array($status_lower, ['cancelled', 'canceled', 'void'])) {
            $row_class = 'cancelled-row';
        }
    ?>
    <tr class="<?= $row_class ?>">
        <td><?= htmlspecialchars($item['receipt_id']) ?></td>
        <td><?= htmlspecialchars($item['waiter_name']) ?></td>
        <td><?= htmlspecialchars(date('Y-m-d H:i:s', strtotime($item['order_time']))) ?></td>
        <td><?= htmlspecialchars($item['product']) ?></td>
        <td><?= (int)$item['quantity'] ?></td>
        <td><?= number_format($item['buying_price'], 2) ?></td>
        <td><?= number_format($item['selling_price'], 2) ?></td>
        <td><?= number_format($item['total'], 2) ?></td>
        <td><?= htmlspecialchars($item['payment_mode']) ?></td>
        <td><?= htmlspecialchars($item['status']) ?></td>
    </tr>
<?php endforeach; ?>

      <?php else: ?>
        <tr><td colspan="10" class="text-center">No sales data found for the selected date range.</td></tr>
      <?php endif; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="4" class="text-end">Totals:</th>
        <th><?= (int)$total_qty ?></th>
        <th><?= number_format($total_cost, 2) ?></th>
        <th>-</th>
        <th><?= number_format($total_sales, 2) ?></th>
        <th colspan="2"></th>
      </tr>
      <tr>
        <th colspan="7" class="text-end text-danger">Total Unpaid (Ksh):</th>
        <th class="text-danger"><?= number_format($total_unpaid, 2) ?></th>
        <th colspan="2"></th>
      </tr>
    </tfoot>
  </table>

  <div class="row mt-4">
    <div class="col-md-4">
      <div class="card text-white bg-primary mb-3 shadow">
        <div class="card-header">Total Sales</div>
        <div class="card-body">
          <h4 class="card-title">Ksh <?= number_format($total_sales, 2) ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-dark bg-warning mb-3 shadow">
        <div class="card-header">Total Cost</div>
        <div class="card-body">
          <h4 class="card-title">Ksh <?= number_format($total_cost, 2) ?></h4>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-success mb-3 shadow">
        <div class="card-header">Profit Margin</div>
        <div class="card-body">
          <h4 class="card-title">Ksh <?= number_format($total_profit, 2) ?></h4>
          <p class="card-text">
            <?= $total_sales > 0 ? round(($total_profit / $total_sales) * 100, 2) . '%' : '0%' ?> of Sales
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script>
$(document).ready(function() {
  // Get totals & current time from PHP for export footers
  const totalPaid = "<?= number_format($total_sales, 2) ?>";
  const totalUnpaid = "<?= number_format($total_unpaid, 2) ?>";
  const totalCost = "<?= number_format($total_cost, 2) ?>";
  const totalProfit = "<?= number_format($total_profit, 2) ?>";
  const reportPeriod = "<?= $startDate ?> to <?= $endDate ?>";
  const generatedTime = "<?= $currentDateTime ?>"; // 🕒 current date/time

  $('#salesTable').DataTable({
    dom: 'Bfrtip',
    buttons: [
      { 
        extend: 'excelHtml5',
        className: 'btn btn-success btn-sm',
        text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
        footer: true,
        messageTop: `SUMMER GREEN GARDEN - Sales Report by Item\nPeriod: ${reportPeriod}`,
        messageBottom: `Generated on: ${generatedTime}\n\nTotal Paid (Cleared): Ksh ${totalPaid}\nTotal Unpaid: Ksh ${totalUnpaid}\nTotal Cost: Ksh ${totalCost}\nProfit: Ksh ${totalProfit}`
      },
      { 
        extend: 'pdfHtml5',
        className: 'btn btn-danger btn-sm',
        orientation: 'landscape',
        pageSize: 'A4',
        text: '<i class="bi bi-file-earmark-pdf"></i> Export PDF',
        footer: true,
        messageTop: function () {
          return 'SUMMER GREEN GARDEN - Sales Report by Item\nPeriod: ' + reportPeriod;
        },
        messageBottom: function () {
          return 'Generated on: ' + generatedTime + '\n\nTotal Paid (Cleared): Ksh ' + totalPaid + '\nTotal Unpaid: Ksh ' + totalUnpaid + '\nTotal Cost: Ksh ' + totalCost + '\nProfit: Ksh ' + totalProfit;
        }
      },
      { 
        extend: 'print',
        className: 'btn btn-info btn-sm',
        text: '<i class="bi bi-printer"></i> Print',
        footer: true,
        messageTop: `<h4>SUMMER GREEN GARDEN - Sales Report by Item</h4><p>Period: ${reportPeriod}</p>`,
        messageBottom: `<p><b>Generated on:</b> ${generatedTime}<br><b>Total Paid (Cleared):</b> Ksh ${totalPaid}<br><b>Total Unpaid:</b> Ksh ${totalUnpaid}<br><b>Total Cost:</b> Ksh ${totalCost}<br><b>Profit:</b> Ksh ${totalProfit}</p>`
      }
    ],
    order: [[2, 'desc']],
    responsive: true
  });
});
</script>

</div>
</div>

<?php
$stmt->close();
$conn->close();
?>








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
