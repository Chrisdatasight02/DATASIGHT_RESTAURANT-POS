<?php
session_start();
include("db_conn/db.php");

$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";
$DOCTOR_NAME=$_SESSION['userName'];

if ( (!isset($_SESSION['userNameId'])) && (!isset($_SESSION['userName'])) && (!isset($_SESSION['userRole'])) || $MY_CKECKS != $MY_ROLE) {
  header("Location: login/index.php");
  exit;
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
    <?php include("includes/side_bar.php"); ?>  
    <!-- /#sidebar -->

    <div id="page-content-wrapper">
      <!-- NAV BAR -->
      <?php include("includes/nav_bar.php"); ?>

      <h5 style="text-align: right;" class="container">Welcome: <?php echo htmlspecialchars($_SESSION['userName']); ?></h5>
      <div class="container">

        <div class="container-fluid">

          <div style="background-color: #d1d1e0;border-radius: 15px;">
            <form method="post">
              <div class="row">
                <div class="col-sm-3">
                  <label><b>Start Date</b></label>
                  <input type="date" name="startDate" id="startDate" class="form-control" style="width: 200px">&nbsp;&nbsp;&nbsp;
                </div>
                <div class="col-sm-3">
                  <label><b>Stop Date</b></label>
                  <input type="date" name="stopDate" id="stopDate" class="form-control" style="width: 200px">
                </div>
                <div class="col-sm-3">
                  <label><b>Search</b></label><br>
                  <input type="submit" class="btn btn-info" name="search" id="search" value="search">
                </div>
              </div>
            </form>
          </div>

          <div style="text-align: left;padding-left: 15px; margin-top:10px">
            <p class="fa fa-user" style="font-size: 25px; color: white; padding:5px 7px; border-radius: 5px; background-color: #007bff">
              &nbsp;Sales Total: <b id="total_sales">0.00</b> &emsp;Cost Total: <b id="total_cost">0.00</b> &emsp;Profit: <b id="profit_total">0.00</b>
            </p>
            <span class="fas fa-circle-notch fa-spin" id="loading_spinner" style="display:none"></span>
          </div>

          <div class="col-sm-12">
            <table class="table table-bordered" id="mytable">
              <thead>
                <tr style="background-color: #007bff;color: #FFFFFF">
                  <th>Receipt No</th> 
                  <th>Payment</th> 
                  <th>Total Sale</th>
                  <th>Total Cost</th>
                  <th>Served By</th>
                  <th>Action</th>
                  <th>Action</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody id="my_data">
                <!-- Data rows go here via JS / server -->
              </tbody>
              <tfoot>
                <tr style="font-weight: bold; background-color: #f1f1f1">
                  <td colspan="2">Totals</td>
                  <td id="footer_total_sale">0.00</td>
                  <td id="footer_total_cost">0.00</td>
                  <td colspan="4" id="footer_profit">0.00</td>
                </tr>
              </tfoot>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>

</body>
</html>

<script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>

<script>
$(document).ready(function(){

  // function to load data by AJAX and fill the table + calculate totals
  function loadSalesData(startDate, stopDate){
    $('#loading_spinner').show();

    $.ajax({
      url: 'processing/fetch_sales_report.php',  // You should have a PHP script that returns JSON with fields: receipt_no, payment, total_sale, total_cost, served_by etc.
      method: 'POST',
      data: { START_DATE: startDate, STOP_DATE: stopDate },
      dataType: 'json',
      success: function(data){
        $('#loading_spinner').hide();
        let tbody = '';
        let totalSale = 0;
        let totalCost = 0;

        data.forEach(function(row){
          tbody += '<tr>';
          tbody += '<td>' + row.receipt_no + '</td>';
          tbody += '<td>' + row.payment + '</td>';
          tbody += '<td class="sale_val">' + parseFloat(row.total_sale).toFixed(2) + '</td>';
          tbody += '<td class="cost_val">' + parseFloat(row.total_cost).toFixed(2) + '</td>';
          tbody += '<td>' + row.served_by + '</td>';
          tbody += '<td><!-- action --></td>';
          tbody += '<td><!-- action --></td>';
          tbody += '<td><!-- action --></td>';
          tbody += '</tr>';

          totalSale += parseFloat(row.total_sale);
          totalCost += parseFloat(row.total_cost);
        });

        $('#my_data').html(tbody);

        let profit = totalSale - totalCost;

        // Update header display
        $('#total_sales').text(totalSale.toFixed(2));
        $('#total_cost').text(totalCost.toFixed(2));
        $('#profit_total').text(profit.toFixed(2));

        // Update footer display
        $('#footer_total_sale').text(totalSale.toFixed(2));
        $('#footer_total_cost').text(totalCost.toFixed(2));
        $('#footer_profit').text(profit.toFixed(2));

      },
      error: function(xhr, status, error){
        $('#loading_spinner').hide();
        console.error(error);
        alert('Error loading data');
      }
    });
  }

  // When Search button clicked
  $(document).on('click', '#search', function(e){
    e.preventDefault();
    const START_DATE = $("#startDate").val();
    const STOP_DATE = $("#stopDate").val();
    loadSalesData(START_DATE, STOP_DATE);
  });

  // Optionally, initialize with some data
  // loadSalesData(/* default dates */);

  // If you want export with DataTables including the footer
  $('#mytable').DataTable({
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        text: 'Export Excel',
        footer: true,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'pdfHtml5',
        text: 'Export PDF',
        footer: true,
        exportOptions: {
          columns: ':visible'
        }
      },
      {
        extend: 'print',
        text: 'Print',
        footer: true,
        exportOptions: {
          columns: ':visible'
        }
      }
    ],
    // other DataTables options here
    paging: false,
    searching: false,
    ordering: false
  });

});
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
