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
<button type="button" class="btn btn-success" data-toggle="modal" id="show_product_insert_form">
 Add New Product
</button>
</div>
<br>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success" style="color: white" >
        <h4 class="modal-title" id="exampleModalLabel" >Add New Product</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: green;font-weight:bolder">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="productName" placeholder="Product Name" required="true">
                                
                           
                        
                        
                            
                                <label style="color: green;font-weight:bolder">Product Id</label>
                                <input type="number" class="form-control" id="Product_id" name="Product_id" placeholder="Product Id" required="true"style="display: none;" readonly>
                                
                            
                        

                        
                            
                                <label style="color: green;font-weight:bolder">Description</label>
                                <input type="text" class="form-control" id="productdescription" name="productdescription" placeholder="Product Description" value="Product unit" >
                                
                        
                        



                    
                                <label style="color: green;font-weight:bolder">Selling Price</label>
                                <input type="number" class="form-control" id="retailPrice" name="retailPrice" placeholder="Selling Price" required="true" value="200">
                                
                            
                    


                        
                            
                                <label style="color: green;font-weight:bolder">Buying Price</label>
                                <input type="number" class="form-control" id="costPrice" name="costPrice" placeholder="Buying Price" required="true" value="100">
                                
                            
                        

                        
                              <div>
                                <label style="color: red;font: bolder">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Quantity" required="true" value="500">
                                
                              </div>



                           

                        
                            
                                <label style="color: green;font-weight:bolder" >Last Price</label>
                                <input  type="number" class="form-control" id="last_price" name="last_price" placeholder="Last Price" required="true" value="0">

                        <label style="color: green;font-weight:bolder">Product Tax</label>
                           <select  class="form-control"  id="vat" name="vat" required="true" value="vat"  >
                            <option>NO TAX</option>
                             <option>VAT @0%</option>
                            <option>VAT @16%</option>
                            <option>GST @6%</option>
                             <option>VAT @20%</option>
                        
                                </select>

                               
                                 <label style="color: green;font-weight:bolder">Barcode</label>
                                <input  type="text" class="form-control" id="barcode" name="barcode" placeholder="Barcode" required="true" value="Product code ">

                                 <label style="color: green;font-weight:bolder">Supplier</label>
                                <input type="text" class="form-control" id="supplier" name="supplier" placeholder="Supplier" required="true" >
                        
               
            </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-success" id="save">Save</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->

 <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-success">  
                                    <th >Product Name</th> 
                                    <th style="display: ;">Product Description</th>  
                                    <th >Selling Price</th>
                                    <th>Buying Price</th>
                                    <th>Quantity</th>

                                     

                                   <th style="display: none;">XX</th>
                                   <th style="display: none;">Dif</th>

                                    <th style="display: none;">last Price</th>
                                     <th style="display: none;">VAT</th>
                                     <th style="display: none;">Product Code</th>
                                     <th style="display: none;">Supplier</th>
                                   <th>Action</th>
                                   <th >Action</th>

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM product ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["product_name"]; ?></td>
                                    <td style="display: ;"><?php echo $row["description"]; ?></td>
                                    <td><?php echo number_format($row["price_retail"]); ?></td>
                                    <td ><?php echo $row["price_cost"]; ?></td>
                                    <td><?php echo $row["quantity"]; ?></td>
                                  <td style="display: none;" class="stock_take" contenteditable></td>
                                  <td style="display: none;"style="background-color: black;color: white;font-weight: bold;"></td>
                                    <td style="display: none;"><?php echo $row["last_price"]; ?></td>
                                     <td style="display: none;"><?php echo $row["vat"]; ?></td>
                                      <td style="display: none;"><?php echo $row["bar_code"]; ?></td>
                                     <td style="display: none;"><?php echo $row["supplier"]; ?></td>

                                    <td><input type="button" name="edit" value="Edit" id="<?php echo $row["id"]; ?>" class="btn btn-success btn-sm  EditHandler" /></td>  

                                    <td ><input type="button" name="delete" value="Delete" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    
                                    
                                    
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
<div class="col-lg-6" >
    <ul class="list-group" >
        <li class="list-group-item active" id="my_stock_value" aria-current="true"  style="font-size: 30px  "><h4>Stock Value</h4></li>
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
 calculate_stock_value();


    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************
// $("#mytable").DataTable();
 
 //if(no/export)"
  
  
  $("#mytable").DataTable({
        dom: 'lBfrtip',
         pageLength: 500,  // Set the default page length to 500
        buttons: [
               {
              extend:   'excelHtml5',
              text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-dark'
            },
             {
              extend:   'pdfHtml5',
              text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-success'
            },
             {
              extend:   'print',
              text:     'Print&nbsp;<i class="fa fa-print"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-secondary'
            },
            {
              extend:   'copyHtml5',
              text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-info'
            },
        ],
    }); 
  
  
  


      $('.table tbody').on('keyup','.stock_take',function(){


              var currow=$(this).closest('tr');
            var my_qty=currow.find('td:eq(4)').text();
             var my_physical_qty=currow.find('td:eq(5)').text();
             var pos_qty=parseFloat(my_qty); //QUANTITY
             var physical_qty=parseFloat(my_physical_qty); //PHYSICAL QUANTITY
             var the_didderence=pos_qty - physical_qty;
           // alert(the_didderence);
            currow.find('td:eq(6)').text(the_didderence);


         });








  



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
              else if($('#supplier').val().trim()==""){
                $('#supplier').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Supplier is required',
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
                   if (data==1) {
                    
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


                                              setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);
                      
               } else if(data==0){
                  var x="Product Exists!";
                      $.alert({
              title:'Sorry !',
              content: x,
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







$(document).on('click', '.EditHandler', function(){
    var product_id = $(this).attr("id");

     $.ajax({
                url:"processing_pos/edit_product.php",
                method: "post",
                data:{product_id:product_id},  
                dataType:"json",
                success:function(data){
                    
                  $('#productName').val(data.product_name).css('font-weight','bold');  
                    $('#productdescription').val(data.description).css('font-weight','bold');


                    $('#costPrice').val(data.price_cost).css('font-weight','bold');
                    $('#retailPrice').val(data.price_retail).css('font-weight','bold');

                    $('#quantity').val(data.quantity).css('font-weight','bold');
                    $('#last_price').val(data.last_price).css('font-weight','bold');
                    $('#Product_id').val(data.id).css('font-weight','bold');
                    $('#barcode').val(data.bar_code).css('font-weight','bold');
                    $('#supplier').val(data.supplier).css('font-weight','bold');

                   // $('#quantity_adding').show();  //TO SHOW THE ADD QUANTITY FIELD
                    $('#save').hide();
                    $('#update').show();
                    $('#add_quantity').show();
                    $('#add_quantity_2').show();
                    $('#exampleModalLabel').text("Update Product").css('font-weight','bold');
                    $('#productModal').modal('show');
                    
                    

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
              else if($('#supplier').val().trim()==""){
                $('#supplier').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Supplier is required',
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
                      
                  

                 // $('#save').show();
                        $('#update').hide();
                        $('#add_quantity').hide();
                       // location.reload();
     setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);
                      }else if(data==0){
                           var x="Product Name Exists!";
                      $.alert({
              title:'Sorry !',
              content: x,
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });  
                      }

                      else{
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
                 //   location.reload();
                  
                    // resetting();
                   // $('#save').show();
                    $('#update').hide();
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