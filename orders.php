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
<button type="button" class="btn btn-success" data-toggle="modal" id="show_product_insert_form">
 Add New order
</button>
 <CENTER>CASH / MPESA</CENTER>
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
                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Customer Name" required="true">

                                <label style="color: green;font-weight: bolder">order</label>
                                <textarea class="form-control" id="expenseName" name="expenseName" placeholder="order Name" required="true"></textarea>
                                
                           
                        
                        
                            
                                <label style="display: none;">order Id</label>
                                <input type="number" class="form-control" id="expense_id" name="expense_id" placeholder="order Id" required="true"style="display: none;" readonly>
                                
                            
                       

                               
                                <label style="color: green;font-weight: bolder">Amount Charged</label>
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Amount" required="true">
                                

                                 <div id="amount_div">
                                <label style="color: green;font-weight: bolder">Deposit</label>
                                <input type="number" class="form-control" id="deposit" name="deposit" placeholder="deposit" required="true">
                                </div>

                                 <BR>
                                <label style="color: green;font-weight: bolder">PAYMENT MODE</label>
                                <select id="the_payment_mode" name="the_payment_mode">
                                  <option value="CASH">CASH</option>
                                  <option value="MPESA">MPESA</option>
                                  <option value="MULTI-PAYMENT">MULTI-PAYMENT</option>
                                </select>
                                <BR>
                                  <label style="color: green;font-weight: bolder">Balance</label>
                                <input type="number" class="form-control" id="balance" name="balance" placeholder="balance" required="true">

                                   <div class="form-group" align="left" id="multipayment_div" style="display: none;">
                                      <label style="font-weight: bolder;font-size: 15">Cash Paid</label>
                                      <input type="number" class="form-control" id="multipayment_cash_given" name="multipayment_cash_given" style="font-size: larger;font-weight: bolder;font-size: 20px">
                                       <label style="font-weight: bolder;font-size: 15">MPESA Paid</label>
                                      <input type="number" class="form-control" id="multipayment_mpesa_given" name="multipayment_mpesa_given" style="font-size: larger;font-weight: bolder;font-size: 20px">
                                   </div>
                            
                    
               
            </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-success" id="save">Save</button>
        <button type="button" class="btn btn-success" id="post_multipayment" style="display: none;">Post</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->

















   
<br><br><br>

  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-success">  
                                    <th >Client</th> 
                                     <th >order</th> 
                                    <th >Amount</th>
                                    <th >Date</th>
                                    <th >Deposit</th>
                                    <th >Balance</th>
                                    <th >Mode</th>  
                                     <th>Print</th>  
                                       <th style="display: ;">Delete</th>  
                                    
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM orders ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["customer"]; ?></td>
                                  <td><?php echo $row["name"]; ?></td>
                                    <td><?php echo number_format($row["amount"]); ?></td>
                                    <td><?php echo $row["my_date"]; ?></td>
                                    <td><?php echo number_format($row["deposit"]); ?></td>
                                    <td><?php echo number_format($row["balance"]); ?></td>
                                     <td><?php echo $row["mode"]; ?></td>

                                    

                                    <td><input type="button" name="edit" value="print" id="<?php echo $row["id"]; ?>" class="btn btn-success btn-sm EditHandler" /></td>  

                                    

                                       <td style="display: ;"><input type="button" name="delete" value="Clear" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    

                                    
                                    
                                    
                               </tr>  
                               <?php 

                               }  
                               // mysqli_close($conn);
                               ?>
                             
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
                          </div>
      
    </div>

<CENTER>MULTI-PAYMENTS</CENTER>
      <div class="col-sm-12">
       <table class="table table-bordered" id="mytable2">
                          <thead>  
                               <tr class="btn-success">  
                                    <th >Client</th> 
                                     <th >order</th> 
                                    <th >Amount</th>
                                    <th >Date</th>
                                    <th >Cash</th>
                                     <th >Mpesa</th>
                                    <th >Balance</th>
                                     
                                     <th>Print</th>  
                                      <th >Delete</th>  
                                    
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM orders_multipayment   ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["customer"]; ?></td>
                                  <td><?php echo $row["name"]; ?></td>
                                    <td><?php echo number_format($row["amount"]); ?></td>
                                    <td><?php echo $row["my_date"]; ?></td>
                                    <td><?php echo number_format($row["cash"]); ?></td>
                                    <td><?php echo number_format($row["mpesa"]); ?></td>
                                    <td><?php echo number_format($row["balance"]); ?></td>
                                    
                                    

                                    <td><input type="button" name="edit" value="print" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm EditHandler_multipayments" /></td>  

                                    <td ><input type="button" name="delete" value="Delete" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    
                                    
                                    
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
  $("#mytable2").DataTable();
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

    // calculate_stock_value

    // EVENT_LISTENER FOR PAYMENT MODE
        $( "#the_payment_mode" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
             console.log("xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx");
            if (selected_item==="MULTI-PAYMENT"){
                
                $("#save").hide();
                 $("#amount_div").hide();
                $("#multipayment_div").show();
                 $("#post_multipayment").show();
                
               
            }else{
                $("#multipayment_div").hide();
               $("#post_multipayment").hide();
                $("#amount_div").show();
                $("#save").show();
            }
           

        });






    
    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New order").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });













    $('#post_multipayment').click(function(){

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
         else if($('#multipayment_cash_given').val().trim()==""){
        $('#multipayment_cash_given').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'cash amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }
       else if($('#multipayment_mpesa_given').val().trim()==""){
        $('#multipayment_mpesa_given').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'MPESA amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

     
      else{
            $.ajax({
                url:"processing_pos/add_order_multipayment.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   console.log(data);
                   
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
                   console.log(data);
                   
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




$(document).on('click', '.EditHandler', function(){
    var supplier_id = $(this).attr("id");
window.location = "print_order.php?Last_Insert_Id=" + supplier_id;


  });



$(document).on('click', '.EditHandler_multipayments', function(){
    var supplier_id = $(this).attr("id");
window.location = "print_order_multipayment.php?Last_Insert_Id=" + supplier_id;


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