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
  <title>DATASIGHT SOLUTIONS</title>

  <!-- CDN AND LOCAL LIBS -->
  <?php include("includes/cdn_links_and_local_libs.php"); ?>  
  <!--CDN AND LOCAL LIBS END -->
</head>

<body>
  <div class="d-flex" id="wrapper">
    <!-- Sidebar -->
    <?php include("includes/side_bar.php"); ?>  
    <!-- /#sidebar-END -->

    <div id="page-content-wrapper">
      <!-- NAV BAR -->
      <?php include("includes/nav_bar.php"); ?> 
      <!-- NAV BAR END-->

      <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
      <div class="container">  
        <!-- ✅ Fixed button with modal target -->
       <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#productModal" id="show_product_insert_form">
  Add New Product
</button>

<button type="button" class="btn btn-success" data-toggle="modal" data-target="#csvModal">
  Import CSV
</button>
      </div>
      <br>

      <!-- Add / Edit Product Modal -->
      <div class="modal fade" id="productModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header  bg-success" style="color: white">
              <h4 class="modal-title" id="exampleModalLabel">Add New Product</h4>
              <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
              <form id="frmProduct">
                <label style="color: green;font-weight:bolder">Product Name</label>
                <input type="text" class="form-control" id="productName" name="productName" required>

                <input type="hidden" class="form-control" id="Product_id" name="Product_id" readonly>

                <label style="color: green;font-weight:bolder">Description</label>
                <input type="text" class="form-control" id="productdescription" name="productdescription" value="N/A">

                <div class="row">
                  <div class="col-sm-6">
                    <label style="color: green;font-weight:bolder"> Price</label>
                    <input type="number" class="form-control" id="retailPrice" name="retailPrice" required>
                  </div>
                  <div class="col-sm-6">
                    <label style="color: green;font-weight:bolder"></label>
                    <input type="number" class="form-control" id="wholesalePrice" name="wholesalePrice" required>
                  </div>
                </div>

                <label style="color: green;font-weight:bolder">Cost</label>
                <input type="number" class="form-control" id="costPrice" name="costPrice" required>

                <label style="color: red;font: bolder">Quantity</label>
                <input type="number" class="form-control" id="quantity" name="quantity" required>

                <label style="color: green;font-weight:bolder">Last Price</label>
                <input type="number" class="form-control" id="last_price" name="last_price" value="0">

                <label style="color: green;font-weight:bolder">Bar Code</label>
                <input type="text" class="form-control" id="barcode" name="barcode" value="00">

                <label style="color: green;font-weight:bolder">Supplier</label>
                <input type="text" class="form-control" id="supplier" name="supplier" required>



                   <label style="color: green;font-weight:bolder">Category</label>
<select class="form-control" id="category" name="category">
  <option value="">Select Category</option>/Unit
  <?php
    $cat_query = "SELECT DISTINCT category FROM product WHERE category IS NOT NULL AND category != '' ORDER BY category ASC";
    $cat_result = mysqli_query($conn, $cat_query);
    while($cat = mysqli_fetch_assoc($cat_result)) {
      echo "<option value='".htmlspecialchars($cat['category'], ENT_QUOTES)."'>".$cat['category']."</option>";
    }
  ?>
  <option value="__add_new__">Add new category...</option>
</select>

<!-- Hidden input for new category -->
<input type="text" class="form-control mt-2" id="new_category_name" name="new_category_name" placeholder="Enter new category" style="display: none;">
              </form>
            </div>


            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="button" class="btn btn-primary" id="update" style="display:none;">Update</button>
              <button type="button" class="btn btn-primary" id="save">Save</button>
            </div>
          </div>
        </div>
      </div>


<!-- CSV Import Modal -->
<div class="modal fade" id="csvModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">

      <div class="modal-header bg-primary text-white">
        <h4 class="modal-title">Import Products CSV</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>

      <form action="processing_pos/import_products_csv.php" method="POST" enctype="multipart/form-data">

        <div class="modal-body">

          <div class="alert alert-info">
            UPLOAD CSV FILE:
            <br>
           
          </div>

          <input type="file" name="csv_file" class="form-control" accept=".csv" required>

        </div>

        <div class="modal-footer">
          <button type="submit" name="importCSV" class="btn btn-success">
            Upload CSV
          </button>

          <button type="button" class="btn btn-secondary" data-dismiss="modal">
            Close
          </button>
        </div>

      </form>

    </div>
  </div>
</div>

<a href="sample_products.csv" class="btn btn-info">
  Download  CSV
</a>
      <!-- END Modal -->

      <!-- Products Table -->
      <div class="col-sm-12">
        <table class="table table-bordered" id="mytable">
          <thead>  
  <tr class="btn-success">  
    <th>Product Name</th> 
    <th style="display: ;">Product Unit/ Description</th>  
    <th> Price</th>
    <!--<th>Wholesale Price</th>-->
    <th>Cost</th>
    <th>Product Quantity</th>
    <th>Product Category</th> <!-- ✅ New Category Column -->
    <!--<th>XX</th>-->
    <!--<th>Dif</th>-->
    <th style="display: none;">Last Price</th>
    <th>Supplier</th>
    <th>Action</th>
    <th>Action</th>
  </tr>
</thead>

        <tbody id="productTableBody">   
  <?php
  $query = "SELECT * FROM product ORDER BY id DESC";  
  $result = mysqli_query($conn, $query); 
  while($row = mysqli_fetch_array($result)) { ?>  
    <tr>  
      <td><?php echo $row["product_name"]; ?></td>
      <td style="display:;"><?php echo $row["description"]; ?></td>
      <td><?php echo number_format($row["price_retail"]); ?></td>
      <!--<td><?php echo number_format($row["price_wholesale"]); ?></td>-->
      <td><?php echo $row["price_cost"]; ?></td>
      <td><?php echo $row["quantity"]; ?></td>

      <td><?php echo $row["category"]; ?></td> <!-- ✅ New category column -->

      <!--<td class="stock_take" contenteditable></td>
      <td style="background-color:black;color:white;font-weight:bold;"></td>-->
      <td style="display:none;"><?php echo $row["last_price"]; ?></td>
      <td><?php echo $row["supplier"]; ?></td>
      <td><input type="button" name="edit" value="Edit" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm EditHandler" /></td>  
      <td><input type="button" name="delete" value="Delete" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  
    </tr>  
  <?php } ?>
</tbody>  

        </table>
      </div>

      <div class="col-lg-6">
        <ul class="list-group">
          <li class="list-group-item active" id="my_stock_value" style="font-size: 30px">
            <h4>Stock Value</h4>
          </li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>

 
  <script>
$(document).ready(function () {
  // Show Edit Form with Data
  $(document).on("click", ".EditHandler", function () {
    const product_id = $(this).attr("id");

    $.ajax({
      url: "processing_pos/edit_product.php",
      method: "POST",
      data: { product_id: product_id },
      dataType: "json",
      success: function (data) {
        $("#productName").val(data.product_name);
        $("#productdescription").val(data.description);
        $("#costPrice").val(data.price_cost);
        $("#retailPrice").val(data.price_retail);
        $("#quantity").val(data.quantity);
        $("#last_price").val(data.last_price);
        $("#Product_id").val(data.id);
        $("#barcode").val(data.bar_code);
        $("#supplier").val(data.supplier);
        $("#vat").val(data.vat);

        $("#save").hide();
        $("#update").show();
        $("#productModal").modal("show");
        $("#exampleModalLabel").text("Update Product");
      }
    });
  });

  // Update Product
  $("#update").click(function () {
    $.ajax({
      url: "processing_pos/update_product.php",
      method: "POST",
      data: $("#frmProduct").serialize(),
      success: function (data) {
        if (data == 1) {
          alert("Product updated successfully.");
          $("#productModal").modal("hide");
          location.reload();
        } else {
          alert("Failed to update product.");
        }
      }
    });
  });


$('#category').on('change', function() {
  if ($(this).val() === '__add_new__') {
    $('#new_category_name').show();
  } else {
    $('#new_category_name').hide();
  }
});

  

  // Delete Product
  $(document).on("click", ".deleteHandler", function () {
    const product_id = $(this).attr("id");
    if (confirm("Are you sure you want to delete this product?")) {
      $.ajax({
        url: "processing_pos/delete_product.php",
        method: "POST",
        data: { product_id: product_id },
        success: function (data) {
          if (data == 1) {
            alert("Product deleted successfully.");
            location.reload();
          } else {
            alert("Failed to delete product.");
          }
        }
      });
    }
  });
});
</script>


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
