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
 PRODUCT IN STOCK PROFIT
</button>
</div>
<br>


 <div class="col-sm-12">


    <?php


$query = "SELECT product_name, price_cost, price_retail, quantity FROM product";
$result = mysqli_query($conn, $query);

echo "<table border='1' cellpadding='8' cellspacing='0' >
<tr >
    <th>Product</th>
    <th>Buying Price (Ksh)</th>
    <th>Selling Price (Ksh)</th>
    <th>Profit per Unit (Ksh)</th>
    <th>Quantity in Stock</th>
    <th>Total Profit (Ksh)</th>
</tr>";

$grandTotal = 0;

while($row = mysqli_fetch_assoc($result)) {
    $buy = $row['price_cost'];
    $sell = $row['price_retail'];
    $qty = $row['quantity'];

    $profitPerUnit = $sell - $buy;
    $totalProfit = $profitPerUnit * $qty;
    $grandTotal += $totalProfit;

    echo "<tr>
        <td>{$row['product_name']}</td>
        <td>" . number_format($buy, 2) . "</td>
        <td>" . number_format($sell, 2) . "</td>
        <td>" . number_format($profitPerUnit, 2) . "</td>
        <td>{$qty}</td>
        <td>" . number_format($totalProfit, 2) . "</td>
    </tr>";
}

echo "<tr style='font-weight:bold; background-color:#f0f0f0'>
    <td colspan='5'>Grand Total Profit</td>
    <td>Ksh " . number_format($grandTotal, 2) . "</td>
</tr>";

echo "</table>";
?>
      
                         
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
//      setTimeout(function() {
//     // Code to execute after 2 seconds
//      location.reload();
// }, 2000);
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