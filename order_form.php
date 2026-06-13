<?php
session_start();
include("db_conn/db.php");

$MY_CKECKS = $_SESSION['userRole'];
$MY_ROLE = "ADMIN";

$DOCTOR_NAME = $_SESSION['userName'];

if (!isset($_SESSION['userName'])) {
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Waiter Order Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
<link rel="stylesheet" href="libs/bootstrap/css/bootstrap.min.css">

<!-- jQuery FIRST -->
<script src="libs/jquery/jquery.min.js"></script>

<!-- Bootstrap JS -->
<script src="libs/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- jQuery UI -->
<link rel="stylesheet" href="libs/jquery-ui/jquery-ui.css">
<script src="libs/jquery-ui/jquery-ui.min.js"></script>
    <style>
        body { background-color:#0b3d0b; font-family:Segoe UI; padding:15px; min-height:100vh; display:flex; justify-content:center; align-items:flex-start; }
        .container { background-color:#fff; padding:30px; border-radius:15px; width:960px; box-shadow:0 5px 25px rgba(46,125,50,0.4); }
        h2 { color:#1b5e20; text-align:center; margin-bottom:30px; }
        .btn-custom { background-color:#2e7d32; color:white; }
        .btn-custom:hover { background-color:#1b5e20; color:white; }
        .btn-kitchen { background-color:#ff8f00; color:white; border:none; }
        .btn-kitchen:hover { background-color:#ef6c00; }
        .btn-bar { background-color:#1976d2; color:white; border:none; }
        .btn-bar:hover { background-color:#0d47a1; }
        .modal-header { background-color:#2e7d32; color:white; }
        .table thead { background-color:#a5d6a7; }
        .ui-autocomplete { z-index:2000 !important; max-height:260px; overflow-y:auto; background:#fff; box-shadow:0 6px 12px rgba(0,0,0,.15); }
        .ui-menu .ui-menu-item-wrapper { padding:8px 12px; font-size:14px; cursor:pointer; }
        .ui-menu .ui-menu-item-wrapper:hover { background:#f2f2f2; }
    </style>
</head>
<body>

<div class="container">
<a href="expenses.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>

<marquee><h2>DATASIGHT SOLUTIONS POS</h2>
 </marquee>
<div class="row mb-3">

    <div class="col-md-4">
        <label>Table Number</label>
        <select id="tableNumber" class="form-control"></select>
    </div>
    <div class="col-md-4">
    <label>Room Number</label>
    <select id="roomNumber" class="form-control">
        <option value="">Select Room</option>
    </select>
</div>

    <!-- ONLY MOVED HERE (aligned next to Table Number) -->
    <div class="col-md-4">
        <label>Order Type</label>
        <select id="orderType" class="form-control">
            <option value="table">Table</option>
            <option value="room">Room</option>
        </select>
    </div>

    <!-- Auto-fill waiter name from session -->
    <div class="col-md-4">
        <label>Waiter Name</label>
        <input type="text" id="waiterName" class="form-control" value="<?php echo $_SESSION['userName']; ?>" readonly/>
    </div>

    <div class="col-md-4 d-flex align-items-end">
        <button class="btn btn-custom form-control" id="addProduct">SELL</button>
    </div>

</div>

<table class="table table-bordered" id="orderTable">
    <thead>
        <tr>
            <th>Product</th><th>Qty</th><th>+/-</th><th>Price</th><th>Total</th><th>Action</th>
        </tr>
    </thead>
    <tbody id="orderItems"></tbody>
</table>

<div class="text-center">
    <button class="btn btn-kitchen mr-2" id="sendToKitchen">SEND TO KITCHEN</button>
    <button class="btn btn-bar" id="sendToBar">SEND TO RESTAURANT/BAR</button>
</div>
</div>
<!-- Product Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:520px;">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Add Product</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <label>Product Name</label>
                <input type="text" id="productName" class="form-control" placeholder="Enter product name">
                <label class="mt-3">Price</label>
                <input type="number" id="productPrice" class="form-control" placeholder="Enter price"/>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-custom" id="addProductToTable">Add</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    // Populate table numbers
    for (let i = 1; i <= 100; i++) {
        $('#tableNumber').append(`<option value="${i}">Table ${i}</option>`);
    }
    $('#tableNumber').val('1');

    let products = [];

    function renderTable() {
        let rows = '';
        products.forEach((item, index) => {
            let total = (item.quantity * item.price).toFixed(2);
            rows += `<tr>
                <td>${item.name}</td>
                <td>
                    <input type="number" 
                           class="form-control form-control-sm qty-input" 
                           value="${item.quantity}" 
                           data-index="${index}" 
                           min="1" 
                           style="width:80px;text-align:center;">
                </td>
                <td>
                    <button class="btn btn-sm btn-success increase" data-index="${index}">+</button>
                    <button class="btn btn-sm btn-warning decrease" data-index="${index}">-</button>
                </td>
                <td>${item.price.toFixed(2)}</td>
                <td>${total}</td>
                <td><button class="btn btn-sm btn-danger delete" data-index="${index}">Delete</button></td>
            </tr>`;
        });
        $('#orderItems').html(rows);
    }

    // Allow manual quantity editing
    $('#orderItems').on('input', '.qty-input', function () {
        let index = $(this).data('index');
        let newQty = parseInt($(this).val());
        if (isNaN(newQty) || newQty < 1) newQty = 1;
        products[index].quantity = newQty;
        let total = (products[index].quantity * products[index].price).toFixed(2);
        $(this).closest('tr').find('td:nth-child(5)').text(total);
    });

    // Autocomplete product name
    $('#productName').autocomplete({
        source: function (req, res) {
            $.ajax({
                url: 'get_products.php',
                dataType: 'json',
                data: { term: req.term },
                success: function (data) {
                    res(data.map(p => ({
                        label: p.label + ' - Ksh ' + p.price,
                        value: p.value,
                        price: parseFloat(p.price)
                    })));
                },
                error: function () { res([]); }
            });
        },
        minLength: 1,
        focus: function (e, ui) {
            $('#productName').val(ui.item.value);
            return false;
        },
        select: function (e, ui) {
            $('#productName').val(ui.item.value);
            $('#productPrice').val(ui.item.price);
            return false;
        }
    });

    // Show product modal
    $('#addProduct').click(() => {
        $('#productModal').modal('show');
        $('#productName, #productPrice').val('');
    });

    // Add product to order table
    $('#addProductToTable').click(() => {
        let name = $('#productName').val().trim();
        let price = parseFloat($('#productPrice').val());
        if (!name || isNaN(price) || price <= 0) {
            alert('Please select a valid product and price.');
            return;
        }
        let idx = products.findIndex(p => p.name.toLowerCase() === name.toLowerCase());
        if (idx !== -1) {
            products[idx].quantity++;
        } else {
            products.push({ name, quantity: 1, price });
        }
        renderTable();
        $('#productModal').modal('hide');
    });

    $('#orderItems').on('click', '.increase', function () {
        products[$(this).data('index')].quantity++;
        renderTable();
    });

    $('#orderItems').on('click', '.decrease', function () {
        let idx = $(this).data('index');
        if (products[idx].quantity > 1) {
            products[idx].quantity--;
            renderTable();
        }
    });

    $('#orderItems').on('click', '.delete', function () {
        products.splice($(this).data('index'), 1);
        renderTable();
    });

    // Handle kitchen/bar button clicks
    $('#sendToKitchen').click(() => sendOrder('kitchen'));
    $('#sendToBar').click(() => sendOrder('bar'));

   function sendOrder(destination) {
    let tableNumber = $('#tableNumber').val();
    let roomNumber = $('#roomNumber').val(); // IMPORTANT
    let orderType = $('#orderType').val();   // ✅ ADD THIS LINE HERE
    let waiterName = $('#waiterName').val(); // automatically from session

if (products.length === 0) {
    alert('Please add products.');
    return;
}

if (orderType === 'table' && !tableNumber) {
    alert('Please select table number.');
    return;
}

if (orderType === 'room' && !roomNumber) {
    alert('Please select room number.');
    return;
}

        $.ajax({
            url: 'save_order.php',
            type: 'POST',
            dataType: 'json',
            data: {
    table_number: tableNumber,
    room_number: roomNumber,
    order_type: orderType,
    waiter_name: waiterName,
    order_items: JSON.stringify(products),
    destination: destination
},
            success: function (res) {
                if (res.success && res.receipt_id) {
                    let receiptUrl = `print_order_receipt.php?receipt_id=${res.receipt_id}`;
                    if (destination === 'bar') receiptUrl += '&copy=bar';
                    let printWindow = window.open(receiptUrl, '_blank');
                    if (printWindow) {
                        printWindow.focus();
                        printWindow.onload = function() { printWindow.print(); };
                    }
                    alert('Order sent successfully!');
                    products = [];
                    renderTable();
                    $('#tableNumber').val('1');
                    $('#productModal').modal('hide');
                } else {
                    alert('Failed to save order.');
                }
            },
            error: function (xhr, status, error) {
                console.error("Server Error:", xhr.responseText);
                alert('Insufficient Stock: ' + error);
            }
        });
    }

    // Clear bill function
    $('#clearBill').click(function() {
        let receiptId = $('#receiptId').val();
        let paymentMode = $('#payment_mode').val();
        let cashierName = $('#waiterName').val();

        if (!receiptId || !paymentMode) {
            alert('Please select a payment mode.');
            return;
        }

        $.post('clear_bill.php', {
            receipt_id: receiptId,
            payment_mode: paymentMode,
            cashier_name: cashierName
        }, function(res) {
            if (res.status === 'success') {
                alert('Bill cleared successfully!');
                $('#payment_mode').val('CASH');
            } else {
                alert('Error clearing bill: ' + res.message);
            }
        }, 'json');
    });

});
</script>



<script>
function loadRooms() {
    $.ajax({
        url: 'get_rooms.php',
        type: 'GET',
        dataType: 'json',
        success: function (rooms) {
            $('#roomNumber').html('<option value="">Select Room</option>');

            rooms.forEach(room => {
                $('#roomNumber').append(
                    `<option value="${room.number}">${room.name} (${room.number})</option>`
                );
            });
        },
        error: function () {
            alert('Failed to load rooms');
        }
    });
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
