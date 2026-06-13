<?php
session_start();
include("db_conn/db.php");

//CHECK THE SESSION
//include("check_session_script_header/check_session.php");

$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];


if ( (!isset($_SESSION['userNameId'])) && (!isset($_SESSION['userName'])) && (!isset($_SESSION['userRole'])) || $MY_CKECKS != $MY_ROLE) {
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


     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container">  


<div style="background-color: #d1d1e0;border-radius: 15px;">
<form method="post">
<div class="row">
    <div class="col-sm-3">
        <label><b>Start Date</b></label>
        <input type="date" name="startDate" class="form-control" style="width: 200px">&nbsp;&nbsp;&nbsp;
    </div>
    <div class="col-sm-3">
        <label><b>Stop Date</b></label>
        <input type="date" name="stopDate" class="form-control" style="width: 200px">
    </div>
    <select id="my_shop" name="my_shop" style="display: none;">
                <option value="Jubilee" style="font-weight: bolder;"><b>EARB</b></option>
               
    </select>
    <div class="col-sm-3">
        <label><b>Search</b></label><br>
        <input type="submit" class="btn btn-info" name="search" id="search" value="search">
    </div>


    <!-- <div class="col-sm-3">
        <label><b>Select</b></label><br>
        <select class="form-control">
            <option>Today</option>
        </select>
    </div> -->
    
</div>
</form>

</div>



  <div id="dataModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
              <h4 class="modal-title text-center" style="color: white;border-radius: 20px">Details</h4>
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


<div id="dataModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title text-center" style="color: purple;border-radius: 20px">Client Statement</h4>
            </div>
            <div id="temp_id"></div>
            <div class="modal-body" id="client_detail">
              <table class="table table-bordered" id="salesList">
                <thead>
                   <td><b>Id</b></td>
                   <td><b>Product Name</b></td>
                   <td><b>Quantity</b></td>
                   <td><b>Total</b></td>
                </thead>
                <tbody>
                  <?php
                $my_details=$_POST['Details'];
                  echo $query = "SELECT * FROM sales_item WHERE purchase_id= '".$my_details."'";
                   $result = mysqli_query($conn, $query);
                   while($row = mysqli_fetch_array($result)){
                  ?>
                  <tr>
                    <td ><b><?php echo $row["id"]; ?></b></td>
                    <td ><b><?php echo $row["product_name"]; ?></b></td>
                    <td ><b><?php echo $row["qty"]; ?></b></td>
                    <td ><b><?php echo $row["total"]; ?></b></td>
                  </tr>
                   <?php 
                               }  
                                // mysqli_close($conn);
                               ?>
                </tbody>
              </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="alter_delivery" data-dismiss="modal">Update</button>
            </div>
        </div>
    </div>
</div>


<div id="add_data_Modal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
              <h4 class="modal-title text-center " style="color: white;border-radius: 10px">Delivery Payment</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
               
            </div>
            <div class="modal-body" >
                <form method="post" id="insert_form">
                    <label style="display: none">Pay Supplier</label>
                    <input type="hidden" name="supplier_name" id="supplier_name" class="form-control"  />
                    
                    <label style="display: none">product</label>
                    <input type="hidden" name="supplier_product" id="supplier_product" class="form-control"  />
                    
                    <label style="display: none">quantity</label>
                    <input type="hidden" name="supplier_quantity" id="supplier_quantity" class="form-control"  />
                    
                    <label><b>Amount</b></label>
                    <input type="number" name="supplier_total" id="supplier_total" class="form-control" disabled="true" />
                    <br>
                    <label><b>Amount to pay</b></label>
                    <input type="number" name="amount_to_pay" id="amount_to_pay" class="form-control" />
                    <br>
                    <label><b>Payment Method</b></label>
                    <select class="form-control" id="payment_method">
                      <option>Cash</option>
                      <option>Cheque</option>
                      <option>Mpesa</option>
                    </select>
                    <br>

                    <label><b>Memo / Notes</b></label><br>
                    <textarea style="width: 300px;height: 120px" id="notes" class="form-control"></textarea>



                    <input type="hidden" name="supplier_id" id="supplier_id" />
                    <div class="col text-center">
                        <input type="submit" name="insert_two" id="insert_two" value="Submit" class="btn btn-success" />
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>






<div class="container-fluid">
  <div class="row" style="display: none;">
    <div class="col-sm-12">
      <form id="frmProduct">
        <div>
          <h3>Add Supplier</h3>
          <br>
          <div class="row">
            <div class="col-sm-6 col-sm-3">
              <div class="form-group" align="left">
                <label>Supplier Name</label>
                <input type="text" class="form-control" id="supplierName" name="supplierName" placeholder="Supplier Name" required="true">
                <span id="supplier_name_error" style="color: red;font-weight: bold;"></span>
                    </div>
            </div>
                        <div class="col-sm-6 col-sm-3" style="display: none">
                            <div class="form-group" align="left">
                                <label>Supplier Id</label>
                                <input type="number" class="form-control" id="Supplier_id" name="Supplier_id" placeholder="Supplier Id">
                                <span id="supplier_id_error" style="color: red;font-weight: bold;"></span>
                            </div>
                        </div>

            <div class="col-sm-6 col-sm-3">
              <div class="form-group" align="left">
                <label>Product Supplied</label>
                <input type="text" class="form-control" id="product" name="product" placeholder="Product">
                <span id="product_error" style="color: red;font-weight: bold;"></span>
                    </div>
            </div>

                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Quantity">
                                <span id="quantity_error" style="color: red;font-weight: bold;"></span>
                            </div>
                        </div>



          <div class="col-sm-6 col-sm-3">
              <div class="form-group" align="left">
                <label>Total</label>
                <input type="number" class="form-control" id="total" name="total" placeholder="Total" required="true">
                <span id="total_error" style="color: red;font-weight: bold;"></span>
                    </div>
          </div>


                        <div class="col-sm-6 col-sm-3" style="display: none" id="paying">
                            <div class="form-group" align="left">
                                <label>Payments</label>
                                <input type="number" class="form-control" id="payments" name="payments" placeholder="payments">

                            </div>
                        </div>




          </div>

          <div align="right">
              <button type="button" class="btn btn-success" id="save" >Add</button>
              <button type="button" class="btn btn-success" id="update" style="display: none;" >Update</button>
              <button type="button" class="btn btn-warning" id="reset" >Reset</button>
            </div>
        </div>
      </form>
    </div>
  </div>
<br><br><br>



  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr style="background-color: #007bff;color: #FFFFFF">
                                    <th >Delivery No</th>
                                    <th >Client Name</th>
                                    <th >Total Due</th>
                                    <th >Date</th>
                                    <th >Products</th>
                                    <th >Payments</th>
                                    <th >Pay</th>
                                    <th >Delete</th>
                                    

                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                  if(isset($_POST['search'])){
                                  	 $txtStartDate=$_POST['startDate'];
       							     $txtStopDate=$_POST['stopDate'];
                                 $deliveryy="Delivery";
                                 $aa="UNPAID";
                 $query = "SELECT * FROM sales_delivery WHERE  my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND bill_status='".$aa."' ORDER BY id DESC";
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><b><?php echo $row["id"]; ?></b></td>
                                 <td><b><?php echo $row["client_name"]; ?></b></td>
                                    <td><b><?php echo number_format($row["receipt_total"]); ?></b></td>
                                    <td><b><?php echo $row["my_date"]; ?></b></td>
                                   
                                   <td><input type="submit" name="Details" value="Products" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm statement" /></td>
                                    <td><input type="button" name="payments" value="Payments" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm payments" /></td>
                                   <td><input type="button" name="pay" value="Pay" id="<?php echo $row["id"]; ?>" class="btn btn-primary btn-sm pay" /></td>

                                   <td><input type="button" name="delete" value="Clear" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>

                                    
                                    
                                    
                               </tr>  
                               <?php 
                               	}
                               }  
                                mysqli_close($conn);
                               ?>
                             
                               </tbody> 
                          </table>
      <!-- <div class="panel-body table" id="user_data">
         
      </div> -->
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
     $("#mytable").DataTable({
        dom: 'Bfrtip',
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
    // Datatables initialization End

    $('#save').click(function(){

      if ($('#supplierName').val().trim()=="") {
        $('#supplierName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Supplier Name is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
      else if($('#product').val().trim()==""){
        $('#product').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Product is required',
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
      else if($('#total').val().trim()==""){
        $('#total').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Total is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

      else{
            $.ajax({
                url:"processing/add_supplier.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="Product Added!";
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

     $.ajax({
                url:"processing/edit_supplier.php",
                method: "post",
                data:{supplier_id:supplier_id},
                dataType:"json",
                success:function(data){
                    
                  $('#supplierName').val(data.supplier_name).css('font-weight','bold');
                    $('#Supplier_id').val(data.id).css('font-weight','bold');


                    $('#product').val(data.product).css('font-weight','bold');
                    $('#quantity').val(data.quantity).css('font-weight','bold');

                    $('#total').val(data.total).css('font-weight','bold');


                   // $('#quantity_adding').show();  //TO SHOW THE ADD QUANTITY FIELD
                    $('#save').hide();
                    $('#update').show();
                    

                }
            });


  });





$(document).on('click', '#update', function(){

    if ($('#supplierName').val().trim()=="") {
        $('#supplierName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'Supplier Name is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#Supplier_id').val().trim()==""){
        $('#Supplier_id').val("");
        $.alert({
            title:'Sorry !',
            content: 'Supplier ID is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

    else if($('#product').val().trim()==""){
        $('#product').val("");
        $.alert({
            title:'Sorry !',
            content: 'Product is required',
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
    else if($('#total').val().trim()==""){
        $('#total').val("");
        $.alert({
            title:'Sorry !',
            content: 'Total is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

      else{
     $.ajax({
        url:"processing/update_supplier.php",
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
var supplier_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to clear the bill?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/clear_delivery.php",
                method: "post",
                data:{supplier_id:supplier_id},
                dataType:"text",
                success:function(data){
                   location.reload();
                  console.log(data);
                    //resetting();
                    $('#save').show();
                    $('#update').hide();
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });






 $(document).on('click', '.statement', function(){
        var client_id = $(this).attr("id");
        if(client_id != '')
        {
            $.ajax({
                url:"processing/statement_delivery.php",
                method:"POST",
                data:{client_id:client_id},
                success:function(data){
                    $('#insert_form')[0].reset();
                    $('#client_detail').html(data);
                    $('#dataModal').modal('show');

                }
            });
        }
    });
    // $(document).on('click', '.statement', function(){

    //   var my_client_id = $(this).attr("id");
       
    //            window.location = "xy.php?Last_Insert_Id=" + my_client_id;
    //            //  window.location.href ="xx.php";
    //               // window.location.href = "http://stackoverflow.com";

    // });



        $(document).on('click', '.payments', function(){
        var client_id = $(this).attr("id");
        if(client_id != '')
        {
            $.ajax({
                url:"processing/statement_delivery2.php",
                method:"POST",
                data:{client_id:client_id},
                success:function(data){
                    $('#insert_form')[0].reset();
                    $('#client_detail').html(data);
                    $('#dataModal').modal('show');

                }
            });
        }
    });



    // $(document).on('click', '.Pay', function(){
    //     var s_supplier_id = $(this).attr("id");
    //     $.ajax({
    //         url:"../processing/pay.php",
    //         method:"POST",
    //         data:{s_supplier_id:s_supplier_id},
    //         dataType:"json",
    //         success:function(data){
    //             $('#s_name').val(data.supplier_name);
    //             $('#s_product').val(data.product);
    //             $('#s_quantity').val(data.quantity);
    //             $('#s_total').val(data.total);
    //             $('#s_supplier_id').val(data.id);
    //             $('#insert').val("Update");
    //             $('#add_data_Modal').modal('show');
    //         }
    //     });
    // });


    //PAYING THE BILL
    $(document).on('click', '.pay', function(){
        var employee_id = $(this).attr("id");
        console.log(employee_id);
        $.ajax({
            url:"processing/pay.php",
            method:"POST",
            data:{employee_id:employee_id},
            dataType:"json",
            success:function(data){
                console.log(data);
                if (data.receipt_total==0) {
                            $.alert({
              title:'Message !',
              content: 'No Outstanding balance',
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|2000'
            });
                }else{
                $('#supplier_total').val(data.receipt_total);
                $('#supplier_id').val(data.id);

                // $('#insert').val("Update");
                $('#add_data_Modal').modal('show');
              }
            }
        });
    });


     $(document).on('click', '#alter_delivery', function(){
        
        //console.log("employee_id");
        var table_data = [];
        $("#salesList tbody tr").each(function (row, tr) {

                    var sub = {
                        'product_name': $(tr).find('td:eq(1)').text(),
                        'qty': $(tr).find('td:eq(2)').text(),
                        'price': $(tr).find('td:eq(3)').text(),
                        

                    };
                    table_data.push(sub);
                });
        console.log(table_data);
       
    });


//adding qty
//     $('.table').keyup(function(e) {

// console.log("oppppp");
//   });



   $(document).on('click', '#insert_two', function(event){
        event.preventDefault();
       var supplier_total=$("#supplier_total").val();
       var amount_to_pay=$("#amount_to_pay").val();
       var supplier_id=$("#supplier_id").val();
       var payment_method=$("#payment_method").val();
       var notes=$("#notes").val();
       console.log(notes);
        if($('#amount_to_pay').val() == "" || amount_to_pay < 1)
        {
              $.alert({
                    title:'Sorry !',
                    content: 'Amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
        }
        // else if(amount_to_pay > supplier_total){
        //     $.alert({
        //             title:'Sorry !',
        //             content: 'Sorry,You cannot overpay',
        //             type:'red',
        //             autoClose:'ok|3000'
        //         });
        // }
        else
        {
            $.ajax({
                url:"processing/pay2.php",
                method:"POST",
                data:{supplier_total:supplier_total,
                      amount_to_pay:amount_to_pay,
                      supplier_id:supplier_id,
                      payment_method:payment_method,
                      notes:notes,  
                },
                
                success:function(data){
                    console.log(data);
                    $('#insert_form')[0].reset();
                    $('#add_data_Modal').modal('hide');
                    //$('#employee_table').html(data);
                  location.reload();
                }
            });
        }
    });





    $('#reset').click(function(){
            location.reload();
                  
                    $('#save').text("Save");
                    $('#save').show();
                    $('#update').hide();
                   
                    

});
 
 // Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });


    });
  </script>