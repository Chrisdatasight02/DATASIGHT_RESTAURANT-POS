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
 Un-reconciled
</button>


</div>
<br>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-primary" style="color: white" >
        <h4 class="modal-title" id="exampleModalLabel" >Add New Product</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: blue;font-weight:bolder">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="productName" placeholder="Product Name" required="true">
                                
                           
                        
                        
                            
                                <label style="color: blue;font-weight:bolder">Product Id</label>
                                <input type="number" class="form-control" id="Product_id" name="Product_id" placeholder="Product Id" required="true"style="display: none;" readonly>
                                
                            
                        

                        
                            
                                <label style="color: blue;font-weight:bolder">Description</label>
                                <input type="text" class="form-control" id="productdescription" name="productdescription" placeholder="Product Description" value="N/A" >
                                
                        
                        



                    
                                <label style="color: blue;font-weight:bolder">Selling Price</label>
                                <input type="number" class="form-control" id="retailPrice" name="retailPrice" placeholder="Selling Price" required="true">
                                
                            
                    


                        
                            
                                <label style="color: blue;font-weight:bolder">Buying Price</label>
                                <input type="number" class="form-control" id="costPrice" name="costPrice" placeholder="Buying Price" required="true">
                                
                            
                        

                        
                              <div>
                                <label style="color: red;font: bolder">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Quantity" required="true">
                                
                              </div>
                        

                        
                            
                                <label style="color: blue;font-weight:bolder">Last Price</label>
                                <input type="number" class="form-control" id="last_price" name="last_price" placeholder="Last Price" required="true" value="0">

                                 <label style="color: blue;font-weight:bolder">Bar Code</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Bar Code" required="true">
                               
                            
                        

                        
                            
                 

               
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



 <div class="col-sm-12">
  <b>CASH/MPESA</b>
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                $IS_RECONCILED="NO"; 
   
                 $query = "SELECT * FROM sales_item WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm reconcile1" /></td>  

                                     

                                    
                                    
                                    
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









 <div class="col-sm-12">
       <table class="table table-bordered" id="mytable2">
        <b>DELIVERIES</b>
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
        $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM   sales_item_delivery WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile2" /></td>  

                                     

                                    
                                    
                                    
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






<div class="col-sm-12">
  <b>MDOGO MDOGO</b>
       <table class="table table-bordered" id="mytable3">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM  sales_item_delivery2 WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile3" /></td>  

                                     

                                    
                                    
                                    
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







<div class="col-sm-12">
 
       <table class="table table-bordered" id="mytable4">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM  sales_item_direct WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile4" /></td>  

                                     

                                    
                                    
                                    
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








<div class="col-sm-12">
 
       <table class="table table-bordered" id="mytable5">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM  sales_item_direct_multi WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile5" /></td>  

                                     

                                    
                                    
                                    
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




    <div class="col-sm-12">
 
       <table class="table table-bordered" id="mytable6">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM  sales_item_multi WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile6" /></td>  

                                     

                                    
                                    
                                    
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




     <div class="col-sm-12">
 
       <table class="table table-bordered" id="mytable7">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM sales_item_multi_payment WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile7" /></td>  

                                     

                                    
                                    
                                    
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








     <div class="col-sm-12">
 
       <table class="table table-bordered" id="mytable8">
                          <thead>  
                               
                                 <tr class="btn-primary">  
                                    <th >Product Name</th> 
                                     
                                    <th >Selling Price</th>
                                   
                                    <th >Quantity</th>
                                    
                                     <th >Total</th>
                                      <th >Date</th>
                                   <th>Action</th>
                                  

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
                    $IS_AUTHORIZED="NO";
                 $query = "SELECT * FROM sales_item_multi_payment_multi WHERE reconciled='".$IS_RECONCILED."' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td><?php echo number_format($row["selling_price"]); ?></td>
                                    <td><?php echo $row["qty"]; ?></td>
                                     <td><?php echo $row["total"]; ?></td>
                                     <td><?php echo $row["my_date"]; ?></td>

                                    <td><input type="button" name="edit" value="Reconcile" id="<?php echo $row["id"]; ?>" class="btn btn-dark btn-sm  reconcile8" /></td>  

                                     

                                    
                                    
                                    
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








<div class="col-lg-6">
    <ul class="list-group">
        <li class="list-group-item active" id="my_stock_value" aria-current="true" style="font-size: 30px"><h4></h4></li>
       <!-- <li class="list-group-item" id="my_stock_value" style="font-size: 30px"></li> --> 

    </ul>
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
 $("#mytable").DataTable();
  $("#mytable2").DataTable();
   $("#mytable3").DataTable();
   $("#mytable4").DataTable();
   $("#mytable5").DataTable();
   $("#mytable6").DataTable();
   $("#mytable7").DataTable();
   $("#mytable8").DataTable();
 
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



    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New Product").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });







     $('#save').click(function(){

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
               else if($('#quantity').val().trim()==""){
                $('#quantity').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Quantity is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }


      else{
            $.ajax({
                url:"processing_pos/add_product.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                 console.log(data);  
                   if (data=1) {
                    
                    var x="Product Added!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });


                      location.reload();
                      
               }       // resetting();

                }
            });

  }

    });







$(document).on('click', '.reconcile1', function(){
    var transaction_id = $(this).attr("id");

     $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

                $.ajax({
                url:"processing_pos/reconcile1.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });
    
  });







$(document).on('click', '.reconcile2', function(){
    var transaction_id = $(this).attr("id");
    

   $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){
          
             $.ajax({
                url:"processing_pos/reconcile2.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });
  
 
        },
        no:function(){

        }
      }

    });

   


  });



$(document).on('click', '.reconcile3', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile3.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });











$(document).on('click', '.reconcile4', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile4.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });






$(document).on('click', '.reconcile5', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile5.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });






$(document).on('click', '.reconcile6', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile6.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });







$(document).on('click', '.reconcile7', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile7.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });







$(document).on('click', '.reconcile8', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reconcile?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/reconcile8.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reconciled Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                    }
                  
                }
            });

        },
        no:function(){

        }
      }

    });

   


  });














$(document).on('click', '#authorise_all', function(){
      var transaction_id = $(this).attr("id");
      $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Authorize All?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

              $.ajax({
                url:"processing_pos/authorise_all.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                   
                                  $.alert({
                    title:'Success !',
                    content: 'All Authorized Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                // Code to execute after 2 seconds
                                 location.reload();
                            }, 2000);
                   
                  
                }
            });

        },
        no:function(){

        }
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