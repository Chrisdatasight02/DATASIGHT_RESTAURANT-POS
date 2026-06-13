


<?php
session_start();
include("db_conn/db.php");
date_default_timezone_set('Africa/Nairobi'); // ✅ ensure correct local time

$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];

if ( (!isset($_SESSION['userName'])) ) {
  header("Location: login/index.php");
}

?>











<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>DATASIGHT SOLUTIONS</title>



    <!-- CDN AND LOCAL LIBS -->
        <?php
        include("includes/cdn_links_and_local_libs.php");
        ?>  
    <!--CDN AND LOCAL LIBS END -->


</head>

<body>


  <div class="d-flex" id="wrapper">

    <!-- Sidebar -->
        <?php
        include("includes/side_bar.php");
        ?>  
    <!-- /#sidebar-END -->



    
    <div id="page-content-wrapper">
      
      <!-- NAV BAR -->
      <?php
        include("includes/nav_bar.php");
      ?> 

      <!-- NAV BAR END-->






<div class="container-fluid">
    <div class="container text-right">
        <p><b>Welcome : <?php echo $_SESSION['userName']?></b></p>
    </div>




<?php

$servername = "localhost";
$username = "multidos_hotel_datasight";
$password = "U8Qpv7NuSqnVWZLbjMvu";
$database = "multidos_hotel_datasight";

$conn = mysqli_connect($servername, $username, $password, $database);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Cashier Panel</title>
   

<!-- Your Bootstrap 5 override -->
<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">

    <style>
        body {
            background-color: #e0f7ea;
            padding: 20px;
        }
        .receipt-card {
            background-color: #ffffff;
            padding: 15px;
            border: 1px solid #ccc;
            border-left: 6px solid #28a745;
            margin-bottom: 20px;
        }
        .receipt-header {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .btn-action {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <a href="expenses.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>
<!-- LINK TO GO BACK TO HOME PAGE VIA HOT LINK -->

<div class="container">
    
<marquee><h2 class="text-center text-success mb-4">DATASIGHT SOLUTIONS</h2>

 </marquee>

    <div class="row mb-3">
        <div class="col-md-4">
            <label for="tableFilter">Filter by Table:</label>
            <select id="tableFilter" class="form-control">
                <option value="">All Tables</option>
                <?php
                $tables = mysqli_query($conn, "SELECT DISTINCT table_number FROM order_receipts WHERE status = 'pending'");
                while ($row = mysqli_fetch_assoc($tables)) {
                    echo '<option value="'. htmlspecialchars($row['table_number']) .'">Table '. htmlspecialchars($row['table_number']) .'</option>';
                }
                ?>
            </select>
        </div>
        <div class="col-md-4">
            <label for="waiterFilter">Filter by Waiter:</label>
            <select id="waiterFilter" class="form-control">
                <option value="">All Waiters</option>
                <?php
                $waiters = mysqli_query($conn, "SELECT DISTINCT waiter_name FROM order_receipts WHERE status = 'pending'");
                while ($row = mysqli_fetch_assoc($waiters)) {
                    echo '<option value="'. htmlspecialchars($row['waiter_name']) .'">'. htmlspecialchars($row['waiter_name']) .'</option>';
                }
                ?>
            </select>
        </div>
    </div>

    <div id="pendingOrders"></div>
</div>

<!-- Payment Mode Modal -->
<div class="modal fade" id="paymentModeModal" tabindex="-1" aria-labelledby="paymentModeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="paymentModeModalLabel">Select Payment Mode</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <select id="paymentModeSelect" class="form-control">
  <option value="CASH">CASH</option>
  <option value="MPESA">MPESA</option>
  <option value="BANK">BANK</option>
  <option value="UNPAID">UNPAID BILL</option> <!-- 🟢 New option -->
</select>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" id="confirmPaymentModeBtn" class="btn btn-success">Confirm</button>
      </div>
    </div>
  </div>
</div>




<!-- your page content -->

<script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="assets/bootstrap/js/bootstrap.min.js"></script>



<script>
let selectedReceiptId = null; // store receipt id pending clear

function fetchPendingOrders() {
    const table = $('#tableFilter').val();
    const waiter = $('#waiterFilter').val();

    $.get('fetch_pending_orders.php', { table: table, waiter: waiter }, function(data) {
        $('#pendingOrders').html(data);
    });
}

function clearBill(receiptId) {
    selectedReceiptId = receiptId;
    // Show the payment mode modal
    var paymentModal = new bootstrap.Modal(document.getElementById('paymentModeModal'));
    paymentModal.show();
}

$(document).ready(function() {
    fetchPendingOrders();

    // Refetch when filters change
    $('#tableFilter, #waiterFilter').on('change', fetchPendingOrders);

    // Auto-refresh every 10 seconds
    setInterval(fetchPendingOrders, 10000);

    // Confirm button in modal clicked
    $('#confirmPaymentModeBtn').click(function() {
        let paymentMode = $('#paymentModeSelect').val();
        if (!selectedReceiptId) {
            alert("No receipt selected.");
            return;
        }

        // Disable buttons while processing
        $('#confirmPaymentModeBtn').prop('disabled', true);

        $.post("clear_bill.php", { receipt_id: selectedReceiptId, payment_mode: paymentMode }, function(response) {
            if (response.status === 'success') {
                // Close modal
                var paymentModalEl = document.getElementById('paymentModeModal');
                var modalInstance = bootstrap.Modal.getInstance(paymentModalEl);
                modalInstance.hide();

                // Open print window only if selectedReceiptId is valid
                if (selectedReceiptId && !isNaN(selectedReceiptId)) {
                    setTimeout(function() {
                        window.open('print_order_receipt.php?receipt_id=' + selectedReceiptId, '_blank');
                    }, 200);
                } else {
                    alert("Invalid receipt ID, cannot print.");
                }

                fetchPendingOrders();
            } else {
                alert("Failed to clear bill: " + response.message);
            }
        }, 'json').fail(function(err) {
            alert("Error clearing bill.");
            console.error(err);
        }).always(function() {
            $('#confirmPaymentModeBtn').prop('disabled', false);
            selectedReceiptId = null;
        });
    });
});

function printReceipt(receiptId) {
    if (!receiptId) {
        alert("Invalid receipt.");
        return;
    }
    window.open('print_order_receipt.php?receipt_id=' + receiptId, '_blank');
}
</script>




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
