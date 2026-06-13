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










      <!-- *************************BODY********************************************************************-->
<!--<marquee behavior="scroll" direction="left"><h3>Susan's Requests are still not fully processed by lab for OP NO 2812- MARY KALENJI KARAU.</h3></marquee>-->
      <!--<h4 style="text-align: center;padding-left: 15px;font-family: inherit;color: blue"><b>Doctor Dashboard</b></h4>-->
     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container">  
<button type="button" class="btn btn-primary" data-toggle="modal" >
 Deliveries
</button>
</div>
<br>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success" style="color: white" >
        <h4 class="modal-title" id="my_details" ></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: blue;font-weight:bolder">Client Name</label>
                                <input type="text" class="form-control" id="clientName" name="clientName" readonly>
                                
                           
                        
                            
                                <label style="color: blue;font-weight:bolder">Amount Due</label>
                                <input type="text" class="form-control" id="the_amount" name="the_amount" readonly>
                                
                        
                        

                                <br><br>

                    
                                <label style="color: blue;font-weight:bolder">Enter Amount</label>
                                <input type="number" class="form-control" id="amount_to_pay" name="amount_to_pay" placeholder="Enter Amount" required="true">


                                          <br>
                                  <div class="form-group">
                      <label for="inputState" style="color: white;">Payment Mode</label><br>
                       <?php
                        $sql55 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result55 = mysqli_query($conn, $sql55);
                        ?>
                      <select class="form-control" style="font-weight: bolder;" id="the_payment_mode" name="the_payment_mode">
                        <?php
                        if (mysqli_num_rows($result55) > 0) {
                            // Output data of each row
                            while ($row55 = mysqli_fetch_assoc($result55)) {
                                echo '<option value="' . $row55['name'] . '">' . $row55['name'] . '</option>';
                            }
                        } else {
                            echo '<option value="">No options available</option>';
                        }
                        ?>
                       
                      </select>
                  </div>
                                
                            
                    
            </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-primary" id="save">Save</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->







  <div id="dataModal7" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
              <h4 class="modal-title text-center" style="color: white;border-radius: 20px">Products</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                
            </div>
            <div class="modal-body" id="client_detail2">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>





  <div id="dataModal5" class="modal fade">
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













 <div class="col-sm-12">
       <table class="table table-bordered" id="debt_table">
                          <thead>  
                               <tr class="btn-primary">  
                                    <th >Client Name</th> 
                                    <th >No Of Del</th>
                                    <th >Total Due</th>
                                   <th>Action</th>
                                   <th>Action</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 $MY_PAYMENT_MODE="DELIVERY";
                                 $BILL_STS="UNPAID";
                                 $STSS="NO";
   $query = "SELECT client_name, COUNT(*) AS the_client_name, SUM(total) AS the_receipt_total 
FROM sales_item 
WHERE payment_mode ='".$MY_PAYMENT_MODE."' AND bill_status ='".$BILL_STS."' AND back_dated='".$STSS."'  
GROUP BY client_name 
ORDER BY the_receipt_total DESC;
";  
                 $result = mysqli_query($conn, $query); 
                              
                           
                              
                               while($row = mysqli_fetch_array($result))  
                               {  

                                //GETTING THE TOTAL PAID 
                                $Get_payments="SELECT SUM(the_amount) as paid_amount FROM n_payments WHERE client_name='".$row["client_name"]."' AND transaction_model='".$MY_PAYMENT_MODE."' ";
                                 $result_payments = mysqli_query($conn, $Get_payments); 
                                 while($row_payments = mysqli_fetch_array($result_payments)) {
                                    $MY_TOTAL_PAID=(float)$row_payments["paid_amount"];
                                 } 


                                  $Get_payments2="SELECT SUM(total) as paid_amount2 FROM sales_item WHERE client_name='".$row["client_name"]."' AND payment_mode ='".$MY_PAYMENT_MODE."' ";
                                 $result_payments2 = mysqli_query($conn, $Get_payments2); 
                                 while($row_payments2 = mysqli_fetch_array($result_payments2)) {
                                    $MY_TOTAL_PAID2=(float)$row_payments2["paid_amount2"];
                                 } 

                               
                                 $NET_BALANCE_DUE=(float)$MY_TOTAL_PAID2 - (float)$MY_TOTAL_PAID;

                               ?>  
                               <tr style="font-weight:bolder;">  
                                 <td><?php echo $row["client_name"]; ?></td>
                                 <td><?php echo $row["the_client_name"]; ?></td>
                                    <td ><?php echo number_format($NET_BALANCE_DUE); ?></td>
                                    
                                    <td><input type="button" name="edit" value="More" id="<?php echo $row["client_name"]; ?>" class="btn btn-primary btn-sm  more" /></td> 
                                     <td><input type="button" name="edit" value="STMT" id="<?php echo $row["client_name"]; ?>" class="btn btn-primary btn-sm  my_statement" /></td> 

                                     <td><input type="button" name="edit" value="Pay" id="<?php echo $row["client_name"]; ?>" class="btn btn-primary btn-sm  pay" /></td>  

                                   

                                    
                                    
                                    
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
 //calculate_stock_value();


    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************
 $("#debt_table").DataTable();
 
//  $("#mytable").DataTable({
//         dom: 'Bfrtip',
//         buttons: [
//               {
//               extend:   'excelHtml5',
//               text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-dark'
//             },
//              {
//               extend:   'pdfHtml5',
//               text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-success'
//             },
//              {
//               extend:   'print',
//               text:     'Print&nbsp;<i class="fa fa-print"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-secondary'
//             },
//             {
//               extend:   'copyHtml5',
//               text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-info'
//             },
//         ],
//     });



    $('.pay').click(function(){

        
        var currow=$(this).closest('tr');
        var the_total=currow.find('td:eq(2)').text();
        var the_name=currow.find('td:eq(0)').text();
        //alert(the_total);
        $('#my_details').html("Payment");
         $('#clientName').val(the_name).css('font-weight','bold');
         $('#the_amount').val(the_total).css('font-weight','bold');
      
       
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
        // $('#exampleModalLabel').text(+secondElement+).css('font-weight','bold');
        $('#productModal').modal('show');
        
    });







     $('#save').click(function(){
        var the_amount=$('#amount_to_pay').val();
      if ($('#amount_to_pay').val().trim()=="") {
        $('#amount_to_pay').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }else if( parseFloat(the_amount) -  parseFloat(the_amount) !==0 ){

           $.alert({
                    title:'Sorry !',
                    content: 'Please enter a valid Amount',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }else if( parseFloat(the_amount) <=0 ){

           $.alert({
                    title:'Sorry !',
                    content: 'Amount cannot be negative',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
    

      else{
            $.ajax({
                url:"processing_pos/add_delivery_payment.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                 console.log(data);  
                   if (data=1) {
                    
                    var x="Payment Added!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });


                                           setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);
                      
               }       // resetting();

                }
            });

  }

    });







     $(document).on('click', '.more', function(){
    var the_client_name = $(this).attr("id");
      var currow=$(this).closest('tr');
    var Total_due=currow.find('td:eq(2)').text();
  // alert(the_client_name);
   // return;
      $.ajax({
                url:"processing/statement_delivery_all4.php",
                method:"POST",
                data:{
                    the_client_name:the_client_name,
                    Total_due:Total_due
                },
                success:function(data){
                    //console.log(data);
                   // $('#insert_form')[0].reset();
                    $('#client_detail2').html(data);
                    $('#dataModal7').modal('show');

                }
            });


  });







$(document).on('click', '.my_statement', function(){
    var the_client_name = $(this).attr("id");
      $.ajax({
                url:"processing/statement_delivery_all.php",
                method:"POST",
                data:{the_client_name:the_client_name},
                success:function(data){
                    //console.log(data);
                   // $('#insert_form')[0].reset();
                    $('#client_detail').html(data);
                    $('#dataModal5').modal('show');

                }
            });


  });



$(document).on('click', '#update', function(){

    if ($('#productName').val().trim()=="") {
        $('#productName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'Product Name is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#productdescription').val().trim()==""){
        $('#productdescription').val("");
        $.alert({
            title:'Sorry !',
            content: 'Product Description is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

    else if($('#costPrice').val().trim()==""){
        $('#costPrice').val("");
        $.alert({
            title:'Sorry !',
            content: 'Product Buying Price is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }
    else if($('#retailPrice').val().trim()==""){
        $('#retailPrice').val("");
        $.alert({
            title:'Sorry !',
            content: 'Product Selling Price is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }
    else if($('#last_price').val().trim()==""){
        $('#last_price').val("");
        $.alert({
            title:'Sorry !',
            content: 'Product Last Price is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }
     else if($('#barcode').val().trim()==""){
                $('#barcode').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Barcode is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }
      else{
     $.ajax({
        url:"processing_pos/update_product.php",
        method: "post",
        data:$('form').serialize(),
        dataType: "text",
        success: function(data){
          if (data==1) {
          var x="Updated successfully!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                      
                  

                  $('#save').show();
                        $('#update').hide();
                        $('#add_quantity').hide();
                        location.reload();
                      }else{
                        console.log(data);
                             $.alert({
              title:'Message !',
              content: 'Connection Timeout Please try again',
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                      }
        }
      });
    }
  });






$(document).on('click', '.clearing', function(){
    var transaction_id = $(this).attr("id");

     var currow=$(this).closest('tr');
    var Quantity=currow.find('td:eq(1)').text();
     var Product_primary_key=currow.find('td:eq(2)').text();
   
      $.ajax({
                url:"processing/statement_delivery_clearing2.php",
                method:"POST",
                data:{transaction_id:transaction_id,
                      Quantity:Quantity,
                      Product_primary_key:Product_primary_key
                     },
                dataType: "text",

                success:function(data){
                    console.log(data);
                    if (data=="1") {
                          $.alert({
              title:'Sorry !',
              content: 'Balance Exists',
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                    }

                    else{

                     $.alert({
            title:'Message !',
            content: 'Cleared Successfully',
            type:'Success',
            autoClose:'ok|3000'
        });


                                      setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);      
                   

}




                }
            });


  });









  $(document).on('click', '.deleteHandler', function(){
var product_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to delete?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing_pos/delete_product.php",
                method: "post",
                data:{product_id:product_id},  
                dataType:"text",
                success:function(data){
                  if (data==1) {
                               $.alert({
              title:'Success !',
              content:'Deleted Successfully',
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                    location.reload();
                  
                    // resetting();
                    $('#save').show();
                    $('#update').hide();
                    
                  }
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
                url:"processing/stock_value.php",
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
              document.getElementById("my_stock_value").innerHTML = "Stock Value = " + numberFormatter.format(data);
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