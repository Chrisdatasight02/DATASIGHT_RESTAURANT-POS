<?php
session_start();
include("db_conn/db.php");


$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];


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
    
    <!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-toggle="modal" id="show_product_insert_form">
 Add New order
</button> -->

<!--EDIT/ADD PRODUCT MODAL-->

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel" >Modal title</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            <label style="color: green;font-weight: bolder">Customer Name</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required="true" readonly>

                                <label style="color: green;font-weight: bolder">order</label>
                                <textarea class="form-control" id="expenseName" name="expenseName" placeholder="order Name" required="true" readonly></textarea>
                                
                           
                        <BR>
                                  <label style="color: green;font-weight: bolder">Balance</label>
                                <input type="number" class="form-control" id="balance_paying" name="balance_paying" placeholder="balance" required="true" readonly>
                        
                            
                                <label>order Id</label>
                                <input type="text" class="form-control" id="order_id" name="order_id"  required="true" readonly>
                                
                            
                        

                    
                                <label style="color: green;font-weight: bolder">Amount To Pay</label>
                                <input type="number" class="form-control" id="amount_paying" name="amount_paying" placeholder="Amount" required="true" >
                                

                                 <BR>
                                <label style="color: green;font-weight: bolder">PAYMENT MODE</label>
                                <select id="payment" name="payment">
                                  <option value="CASH">CASH</option>
                                  <option value="MPESA">MPESA</option>
                                </select>
            
                                 </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-success" id="post_payment">Save</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->


<div id="dataModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
              <h4 class="modal-title text-center" style="color: white;border-radius: 20px">Statement</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                 
            </div>
            <div class="modal-body" id="client_detail">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<br><br><br>

  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-success">  
                                    <th >Client</th> 
                                     <th >order</th> 
                                    <th >Amount</th>
                                    <th >Date</th>
                                    <th style="display: none;">Deposit</th>
                                    <th >Balance</th>
                                    <th >Mode</th>  
                                     <th style="display: none;">Print</th>  
                                      <th>Action</th> 
                                       <th>Action</th>  
                                    
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM orders WHERE balance !=0 ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["customer"]; ?></td>
                                  <td><?php echo $row["name"]; ?></td>
                                    <td><?php echo $row["amount"]; ?></td>
                                    <td><?php echo $row["my_date"]; ?></td>
                                    <td style="display: none;"><?php echo $row["deposit"]; ?></td>
                                    <td><?php echo $row["balance"]; ?></td>
                                     <td><?php echo $row["mode"]; ?></td>

                                    

                                    <td style="display: none;"><input type="button" name="edit" value="print" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm EditHandler" /></td>  

                                    <td ><input type="button" name="delete" value="pay" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm pay_order" /></td>  
                                    <td ><input type="button" name="delete" value="statement" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm the_statement" /></td>  

                                    
                                    
                                    
                               </tr>  
                               <?php 

                               }  
                                mysqli_close($conn);
                               ?>
                             
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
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





 $(document).on('click', '.the_statement', function(){
        var client_id = $(this).attr("id");
        if(client_id != '')
        {
            $.ajax({
                url:"processing/statement_orders.php",
                method:"POST",
                data:{client_id:client_id},
                success:function(data){
                   // $('#insert_form')[0].reset();
                    $('#client_detail').html(data);
                    $('#dataModal').modal('show');

                }
            });
        }
    });


    $('.pay_order').click(function(){
      $('#frmProduct').trigger("reset");
      var supplier_id = $(this).attr("id");
     // alert(supplier_id);
      $('#order_id').val(supplier_id);
        $.ajax({
                url:"processing_pos/edit_order.php",
                method: "post",
                data:{supplier_id:supplier_id},  
                dataType:"json",
                success:function(data){
                    
                  $('#customer_name').val(data.customer).css('font-weight','bold');  
                    $('#expenseName').val(data.name).css('font-weight','bold');


                    $('#balance_paying').val(data.balance).css('font-weight','bold');
                   
                 
                        $('#save').show();
                         $('#update').hide();
                         $('#add_quantity').hide();
                         $('#add_quantity_2').hide(); 
                         $('#exampleModalLabel').text("Pay order").css('font-weight','bold');
                        $('#productModal').modal('show');
                    

                }
            });

        
     
        
    });

    $('#save').click(function(){

      if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'order is required',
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
      else if($('#balance').val().trim()==""){
        $('#balance').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'balance is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }
         else if($('#deposit').val().trim()==""){
        $('#deposit').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'deposit is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

     
      else{
            $.ajax({
                url:"processing_pos/add_order.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="order Added!";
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

  $('#post_payment').click(function(){

      if ($('#amount_paying').val().trim()=="") {
        $('#amount_paying').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
     
      else{
            $.ajax({
                url:"processing_pos/pay_bill.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="Success!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|1000'
            });


                }
            });

  }

    });


$(document).on('click', '.EditHandler', function(){
    var supplier_id = $(this).attr("id");
window.location = "print_order.php?Last_Insert_Id=" + supplier_id;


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
                url:"processing_pos/delete_order.php",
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