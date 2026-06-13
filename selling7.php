<?php
session_start();
include("db_conn/db.php");

 

$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];



?>

<html>
<head>
    <title></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Jquery -->
    <script src="libs/jquery/jquery.js"></script>

    <!--  JQUERY UI -->
    <link rel="stylesheet" type="text/css" href="libs/jquery-ui/jquery-ui.css">
    <link rel="stylesheet" type="text/css" href="libs/jquery-ui/jquery-ui.structure.css">
    <link rel="stylesheet" type="text/css" href="libs/jquery-ui/jquery-ui.theme.css">
    <script src="libs/jquery-ui/jquery-ui.js"></script>

    <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" /> -->

    <!--    Bootstrap -->
    <link rel="stylesheet" type="text/css" href="libs/bootstrap/dist/css/bootstrap.min.css">
    <script src="libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--    <link rel="stylesheet" type="text/css" href="../libs/bootstrap-4.5.3-dist/css/bootstrap.min.css">-->
    <!--    <script src="../libs/bootstrap-4.5.3-dist/js/bootstrap.min.js"></script>-->

    <!-- Jquery Confirm-->
    <link rel="stylesheet" type="text/css" href="libs/jquery confirm/css/jquery-confirm.css">
    <script src="libs/jquery confirm/js/jquery-confirm.js"></script>

    <!--    DataTables-->
    <link rel="stylesheet" type="text/css" href="libs/dataTables/DataTables-1.10.22/css/jquery.dataTables.min.css">
    <script src="libs/dataTables/DataTables-1.10.22/js/jquery.dataTables.min.js"></script>

  <style type="text/css">
        .ui-autocomplete-row
        {
            padding:8px;
            background-color: #f4f4f4;
            border-bottom:1px solid #ccc;
            font-weight:bold;
        }
        .ui-autocomplete-row:hover
        {
            background-color: #ddd;
        }

  .table-wrap {
  height: 400px;
  overflow-y: auto;
}

/*th {
  
  position: sticky;
  top: 0;  Don't forget this, required for the stickiness 
  box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
}*/



/*DISABLE HIGHLIGHTING START*/
.no-select {
            user-select: none; 
            -webkit-user-select: none; 
            -moz-user-select: none; 
            -ms-user-select: none; 
        }
/*DISABLE HIGHLIGHTING END*/

    </style>

</head>
<body class="no-select">
   <a href="expenses.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>
<!-- LINK TO GO BACK TO HOME PAGEVIA HOT LINK -->

           <!-- <a href="home.php" id="home_page">Home</a>-->
<!--	  <a href="product.php" target="_blank"></a>-->
<!--<a href="product.php" target="_blank">sell</a>-->
         
          <!-- LINK TO GO BACK TO HOME PAGEVIA HOT LINK -->
<div class="container-fluid">





    <div class="row">
        <div class="col-sm-12" style="display: none">
            <form id="frmProduct">
                <div>
                    <h3>Add Product</h3>
                    <br>
                    <div class="row">
                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Product Name</label>
                                <input type="text" class="form-control" id="productName" name="productName" placeholder="Product Name">

                            </div>
                        </div>

                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Description</label>
                                <input type="text" class="form-control" id="description" name="description" placeholder="Description">

                            </div>
                        </div>

                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Retail Price</label>
                                <input type="text" class="form-control" id="retailPrice" name="retailPrice" placeholder="Retail Price">

                            </div>
                        </div>



                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Cost Price</label>
                                <input type="text" class="form-control" id="costPrice" name="costPrice" placeholder="Cost Price" required="true">

                            </div>
                        </div>



                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>QTY</label>
                                <input type="text" class="form-control" id="qty" name="qty" placeholder="qty" value="1" required="true">

                            </div>
                        </div>

                        <div class="col-sm-6 col-sm-3">
                            <div class="form-group" align="left">
                                <label>Last Price</label>
                                <input type="text" class="form-control" id="lastPrice" name="lastPrice" placeholder="Last Price"  required="true">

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


    <div class="col-sm-8">
        <div class="row">
            <div class="col-md-3">

            </div>
            <div class="col-md-6">
                <input type="text" id="search_data" placeholder="Search Here" autocomplete="off" class="form-control input-lg"  />
                <div id="error_message" style="background-color: red;color: white;text-align: center;font-size: 30px;"></div>
            </div>
            <div class="col-md-3">

            </div>
        </div>

  
  <table class="table table-bordered">
        <thead style="background-color: #007bff;color:#FFFFFF;">
            <tr>
                <th style="width: 100px;font-size: 14px;">Remove</th>
                <th style="width: 50px;font-size: 14px;">Add</th>
                <th style="width: 50px;font-size: 14px;">QTY</th>
                <th style="width: 50px;font-size: 14px;">Less</th>
                <th style="width: 220px;font-size: 14px;">Product Name</th>
                <!--                <th>Category</th>-->
                <!--                <th>Brand</th>-->
                <th style="width: 100px;font-size: 14px;">Retail Price</th>
                <th style="width: 100px;font-size: 14px;display:none;">Sub Total</th>
                <th style="width: 100px;font-size: 14px;display:none;">Stock QTY</th>

                <th style="display: none">Id</th>
                <th >B.P</th>
                <th style="display: none">VAT TOTAL</th> <!-- DISABLE -->
                <th style="display: none">VAT</th> <!-- DISABLE -->
                <th style="display: none">RATE</th> <!-- DISABLE -->
                <th style="width: 17px;font-size: 14px;display: none;">LAST PRICE</th>
                <th style="width: 70px;font-size: 14px;display: none;">Units</th>

            </tr>
            </thead>
    </table>
<div class="table-wrap" id="myDiv">

        <table class="table table-bordered" id="salesList" >
              <thead style="background-color: #007bff;color:#FFFFFF;position:sticky;display: none;">
            <tr>
                <th style="width: 130px;">Remove</th>
                <th style="width: 50px;">Add</th>
                <th style="width: 50px;">QTY</th>
                <th style="width: 50px;">Less</th>
                <th style="width: 220px;">Product Name</th>
                <!--                <th>Category</th>-->
                <!--                <th>Brand</th>-->
                <th style="width: 100px;">Retail Price</th>
                <th style="width: 100px;">Sub Total</th>
                <th style="width: 100px;">In Stock Quantity</th>

                <th style="display: none">Id</th>
                <th style="display: none">B.P</th>
                <th style="display: none">VAT TOTAL</th>
                <th style="display: none">VAT</th>
                <th style="display: none">RATE</th>
                <th style="display: none">LAST PRICE</th>

            </tr>
            </thead>
           
            <tbody>

            </tbody>
        </table>
    </div>



    </div>




    <div class="col-sm-4" >

        <div style="background-color:#007bff;padding-left: 40px;padding-right: 40px;padding-bottom: 3px">
            <div class="col s12 m6 offset-m4">
                <div class="form-group" align="left">
                    <label style="color: white;font-weight: bolder;">Amount Due</label>
                    <input type="text" class="form-control" id="totals" name="totals" placeholder="Total" value="0" disabled="true" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div>


                <div class="form-group" align="left">
                    <label style="color: white;font-weight: bolder;font-size: 15">Amount Due</label>
                    <input type="text" class="form-control" id="totals_converted" name="totals_converted"value="0" disabled="true" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div>
                 <div class="form-group">
                      <label for="inputState" style="color: white;">Payment Mode</label><br>
                      <!-- ******************************************************************** -->

                        <?php
                        $sql55 = "SELECT * FROM  payment_modes"; // Modify your_table to your actual table name
                        $result55 = mysqli_query($conn, $sql55);
                        ?>

                        <select class="form-control" style="font-weight: bolder;" id="the_payment_mode">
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

                     <!-- ******************************************************************** -->
                    
                  </div>
                <div class="form-group" align="left" id="amount_tendered_div">
                    <label style="color: white;font-weight: bolder;font-size: 15">Amount Tendered</label>
                    <input type="number" class="form-control" id="amount_tendered" name="amount_tendered" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div>

                 <div class="form-group" align="left" id="multipayment_div" style="display: none;">
                    <!-- ******************************************************************** -->

                        <?php
                        $sql55 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result55 = mysqli_query($conn, $sql55);
                        ?>

                         <select class="form-control" style="font-weight: bolder;" id="payment_mode_one_select">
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

                     <!-- ******************************************************************** -->
                  
                      <br>
                    <label style="color: white;font-weight: bolder;font-size: 15" id="payment_mode_one_label"></label>&nbsp;<b style="color:white;">Amount</b>
                      <br>
                     <input type="number" class="form-control" id="payment_mode_one_value" name="payment_mode_one_value" style="font-size: larger;font-weight: bolder;font-size: 20px;background-color: black;color: white;font-weight: bolder;" value="1">
                     <br>

                      <!-- ******************************************************************** -->

                        <?php
                        $sql55 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result55 = mysqli_query($conn, $sql55);
                        ?>

                        <select class="form-control" style="font-weight: bolder;" id="payment_mode_two_select">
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

                     <!-- ******************************************************************** -->
                    
                      
                      <br>
                      <label style="color: white;font-weight: bolder;font-size: 15" id="payment_mode_two_label"></label>&nbsp;<b style="color:white;">Amount
                      <br>
                     <input type="number" class="form-control" id="payment_mode_two_value" name="payment_mode_two_value" style="font-size: larger;font-weight: bolder;font-size: 20px;background-color: black;color: white;font-weight: bolder;" value="1">
                     <br>
                     <!-- ******************************************************************** -->

                        <?php
                        $sql55 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result55 = mysqli_query($conn, $sql55);
                        ?>

                        <select class="form-control" style="font-weight: bolder;" id="payment_mode_three_select">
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

                     <!-- ******************************************************************** -->
                 
                      <br>
                      <label style="color: white;font-weight: bolder;font-size: 15" id="payment_mode_three_label"></label>&nbsp;<b style="color:white;">Amount
                      <br>
                     <input type="number" class="form-control" id="payment_mode_three_value" name="payment_mode_three_value" style="font-size: larger;font-weight: bolder;font-size: 20px;background-color: black;color: white;font-weight: bolder;" value="1">


                    
                   
                 
                     
                </div>



                        <!-- *************************DOUBLE PAYMENT DIV START************************************* -->
                      <br>
                 <div class="form-group" align="left" id="double_payment_div" style="display: none;">

                        <?php
                        $sql5599 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result5587 = mysqli_query($conn, $sql5599);
                        ?>

                   <select class="form-control" style="font-weight: bolder;" id="double_payment_one_select">
                        <?php
                        if (mysqli_num_rows($result5587) > 0) {
                            // Output data of each row
                            while ($row5509 = mysqli_fetch_assoc($result5587)) {
                                echo '<option value="' . $row5509['name'] . '">' . $row5509['name'] . '</option>';
                            }
                        } else {
                            echo '<option value="">No options available</option>';
                        }
                        ?>
                    </select>

                     
                    
                      <br>
                      <label style="color: white;font-weight: bolder;font-size: 15" id="double_payment_one_label"></label>&nbsp;<b style="color:white;">Amount
                      <br>
                     <input type="number" class="form-control" id="double_payment_one_value" name="double_payment_one_value" style="font-size: larger;font-weight: bolder;font-size: 20px;background-color: black;color: white;font-weight: bolder;" value="1">

                       <?php
                        $sql88 = "SELECT * FROM  payment_modes2"; // Modify your_table to your actual table name
                        $result34 = mysqli_query($conn, $sql88);
                        ?>
                        <br>
                   <select class="form-control" style="font-weight: bolder;" id="double_payment_two_select">
                          <?php
                        if (mysqli_num_rows($result34) > 0) {
                            // Output data of each row
                            while ($row455 = mysqli_fetch_assoc($result34)) {
                                echo '<option value="' . $row455['name'] . '">' . $row455['name'] . '</option>';
                            }
                        } else {
                            echo '<option value="">No options available</option>';
                        }
                        ?>
                    </select>

                     
                    
                      <br>
                      <label style="color: white;font-weight: bolder;font-size: 15" id="double_payment_two_label"></label>&nbsp;<b style="color:white;">Amount
                      <br>
                     <input type="number" class="form-control" id="double_payment_two_value" name="double_payment_two_value" style="font-size: larger;font-weight: bolder;font-size: 20px;background-color: black;color: white;font-weight: bolder;" value="1">

                 </div> 

                       <!-- *************************DOUBLE PAYMENT DIV END************************************* --> 


                <div class="form-group" align="left">
                    <label style="color: white;font-weight: bolder;font-size: 15">Change</label>
                    <input type="text" class="form-control" id="change_given" name="change_given" disabled="true" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div>
               
               <div class="form-group" align="left">
                    <label style="color: white;font-weight: bolder;font-size: 15">Select Date</label>
                    <input type="date" class="form-control" id="back_dated_date" name="back_dated_date" >
                </div>

                <br>
                <div class="form-group" align="left" id="post_cash_or_mpesa_payment" style="font-weight: bolder;">
                    <button type="button" class="btn btn-danger btn-sm glyphicon glyphicon-print" id="post_transaction" style="font-weight: bolder;" > POST</button>
                </div>
                 <div class="form-group" align="left" id="post_multi_payment" style="font-weight: bolder;display: none;">
                    <button type="button" class="btn btn-danger btn-sm glyphicon glyphicon-print" id="post_multi_payment_transaction" style="font-weight: bolder;" >POST Multi-Payment</button>
                </div>

                 <div class="form-group" align="left" id="post_double_payment" style="font-weight: bolder;display: none;">
                    <button type="button" class="btn btn-danger btn-sm glyphicon glyphicon-print" id="post_double_payment_transaction" style="font-weight: bolder;" >POST Double-Payment</button>
                </div>
              
                  

                  

            </div>
            <!-- <button type="button" class="btn btn-primary btn-sm glyphicon glyphicon-print" id="process_payment" style="font-weight: bolder;" >Print</button><br> -->

        </div>
       
        
        <br>
       

        <div style="background-color: green;padding-top: 20px;padding-left: 30px;display: none;">
            <div class="container row" >

                <div class="form-group" align="left">
                    <label style="font-weight: bolder;color: white">Product Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <input type="text" name="product_name" id="product_name" placeholder="Product Name" style="font-size: 14px" disabled >

                </div>

                <div class="form-group" align="left">
                    <label style="font-weight: bolder;color: white">Change Price&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                    <input type="number" onkeyup="if(!this.checkValidity()){this.value='';alert('Please enter a number')};" name="change_price" id="change_price" placeholder="Change Price" style="font-size: 15px">

                </div>




                <div class="form-group" align="left" style="display: none;">
                    <label style="font-weight: bolder;color: white">Available Quantity &Tab;</label>
                    <input type="number" name="database_quantity" style="font-size: 20px" id="database_quantity" placeholder="Available Quantity" disabled>

                </div>

                <div style="display: none">
                    <div class="form-group" align="left">
                        <label>Cost Price</label>
                        <input type="number" name="price_cost" id="price_cost" placeholder="Cost Price" disabled>
                    </div>

                </div>

                <div style="display: none">
                    <div class="form-group" align="left">
                        <label>Tracking ID</label>
                        <input type="number" name="tracking_id" id="tracking_id" placeholder="Tracking Id">
                    </div>
                </div>

                <div style="display: none">

                    <label>Db Id</label>
                    <input type="number" name="database_id" id="database_id" placeholder="Database Id" disabled>

                </div>

                <div style="display: none">

                    <label>Tax Rate</label>
                    <input type="number" name="tax_rate" id="tax_rate" placeholder="Tax Rate" disabled>

                </div>

            </div>
            <input type="button" class="btn btn-success sell" value="Sell" style="font-weight: bolder;color: white;font-size: 15px"><br><br>
        </div>
    </div>



    <div class="col-sm-8">

    </div>









</div>



</div>


</body>
</html>

<script>
    $(document).ready(function () {
        $("#post_transaction").prop('disabled',true); //disable the post input
        $('#search_data').focus();
        $("#change_given").val("");
        $("#amount_tendered").val("");
        // Datatables initialization
        $("#mytable").DataTable({"lengthMenu": [ 5, 10, 25, 50, 75, 100 ]});
        // Datatables initialization End

     
    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 10 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************


//hot keys
             $(document).keydown(function(e){
    var keycode=e.keyCode;
    if (keycode == 27)
     {
                  $("#home_page").trigger('click');
     }
});


$(document).on('keypress',function(e) {
    if(e.which == 13) {
       $('#search_data').focus();
    }
});


$(document).on('click', '#home_page', function(e){

        window.location ="home.php";
    });





  //IMPORTANT INISIALIZING THE MULTIPAYMENT FIRST PAYMENT MODE
   var my_selected= $('#payment_mode_one_select option').first();
           // var firstOption = $('#the_payment_mode2 option').first();
   var final_select=my_selected.text();
  $("#payment_mode_one_label").html(final_select);



               // EVENT_LISTENER FOR PAYMENT MODE ONE
        $( "#payment_mode_one_select" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
             console.log(selected_item);
             $("#payment_mode_one_label").html(selected_item);
       
        });





  //IMPORTANT INISIALIZING THE MULTIPAYMENT SECOND PAYMENT MODE
   var my_selected2= $('#payment_mode_two_select option').first();
           // var firstOption = $('#the_payment_mode2 option').first();
   var final_select2=my_selected2.text();
  $("#payment_mode_two_label").html(final_select2);



               // EVENT_LISTENER FOR PAYMENT MODE TWO
        $( "#payment_mode_two_select" ).change(function() {
            var selected_item2 = $(this).children("option:selected").val();
             console.log(selected_item2);
             $("#payment_mode_two_label").html(selected_item2);
       
        });



          //IMPORTANT INISIALIZING THE MULTIPAYMENT THREE PAYMENT MODE
   var my_selected3= $('#payment_mode_three_select option').first();
           // var firstOption = $('#the_payment_mode2 option').first();
   var final_select3=my_selected3.text();
  $("#payment_mode_three_label").html(final_select3);



               // EVENT_LISTENER FOR PAYMENT MODE THREE
        $( "#payment_mode_three_select" ).change(function() {
            var selected_item3 = $(this).children("option:selected").val();
             console.log(selected_item3);
             $("#payment_mode_three_label").html(selected_item3);
       
        });
     

 var my_selected3= $('#double_payment_one_select option').first();
           // var firstOption = $('#the_payment_mode2 option').first();
   var final_select3=my_selected3.text();
  $("#double_payment_one_label").html(final_select3);



               // EVENT_LISTENER FOR PAYMENT MODE THREE
        $( "#double_payment_one_select" ).change(function() {
            var selected_item3 = $(this).children("option:selected").val();
             console.log(selected_item3);
             $("#double_payment_one_label").html(selected_item3);
       
        });




         var my_selected3= $('#double_payment_two_select option').first();
           // var firstOption = $('#the_payment_mode2 option').first();
   var final_select3=my_selected3.text();
  $("#double_payment_two_label").html(final_select3);



               // EVENT_LISTENER FOR PAYMENT MODE THREE
        $( "#double_payment_two_select" ).change(function() {
            var selected_item3 = $(this).children("option:selected").val();
             console.log(selected_item3);
             $("#double_payment_two_label").html(selected_item3);
       
        });
     




// DISABLE RIGHT CLICK
 $(document).on('contextmenu', function(e) {
                e.preventDefault();
            });
 // DISABLE RIGHT CLICK






//BARCODE DETECT CODE START
$('#search_data').on('change', function () {
var the_bar_code=$('#search_data').val();
 //MAKE AN AJAX REQUEST AN SUBSTITUTE THE VARIABLES BELOW WITH DATA
   // var product_name="spoon";
   //  var Change_the_price="2000";
   //  var qty=2;
   //  var product_database_id=20;
   //  var cost_price=100;
   //  var tax_rate=10;
   //  var tax_rate_percentage=10;
   //   var product_last_price=20;


               $("#change_given").val("");
                $("#amount_tendered").val("");
                $("#post_transaction").prop('disabled',true);
                $("#multipayment_cash_given").val("");
                $("#multipayment_mpesa_given").val("");
                $("#post_multi_payment_transaction").prop('disabled',true);

                      $.ajax({
                    type: "POST",
                    url: "processing_pos/fetch_barcode.php",
                    dataType: "json",
                    data: {
                        the_bar_code: $("#search_data").val(),
                       
                    },
                    success: function (data) {


                      //   alert("start");

                   //CHECKING IF THE PRODUCT EXISTS IN THE SALES TABLE START
               // my_checks="";
                var tempo;
                table = document.getElementById("salesList");
                 var rows = table.rows;
                  for (var i = 1; i < rows.length; i++) {
                    var cols = rows[i].cells;
                    for (var c = 0; c < cols.length; c++) {
                      if (cols[c].innerText == data.product_name) {
                      
                         var my_checks=cols[4].innerHTML;
                        var The_price=cols[5].innerHTML; //THE PRICE
                         var my_checks8=cols[6].innerHTML; //THE SUB TOTAL
                         

                        var my_checks2=parseFloat(cols[2].innerHTML);//THE QUANTITY SPECIFIED
                        var adding_qty=my_checks2 + 1; //adding one to initial qty if the product exists
                         cols[2].innerHTML=adding_qty;
                          var final_qty=parseFloat(cols[5].innerHTML) * parseFloat(cols[2].innerHTML) ;

                     // alert(parseFloat(data.quantity) + parseFloat(my_checks2));
                   
                         cols[6].innerHTML=final_qty;

                          var my_checks5=cols[2].innerHTML;//THE QUANTITY SPECIFIED


                      }
             

                    }
                  }
           

                     if(my_checks ==data.product_name){

                //  var ab="Sorry,the product exists in the sales table.Please add the QTY";
                //      $.alert({
                //     title:'Sorry !',
                //     content: ab,
                //     type:'green',
                //     autoClose:'ok|7000'
                // });

                }



                else if (my_checks5){
                     console.log("xxxxxxxxxxxxxxxxxxxxxxxxxx"+my_checks5);
                    var a="Insufficient Stock, in-stock QTY is ";
                     $.alert({
                    title:'Sorry !',
                    content: a,
                    type:'green',
                    autoClose:'ok|7000'
                });
                       // CLEARING THE AUTOCOMPLETE TEXTBOX
                    $("#search_data").autocomplete({
                        // ...
                        close: function(el) {
                            el.target.value = '';
                        }
                    });

                }

                else{


                       var Change_the_price= data.price_retail;
                       var product_name= data.product_name;
                       var cost_price= data.price_cost;
                       var product_last_price= data.last_price;
                       var bar_code= data.bar_code;
                        var product_database_id= data.id;
                        var in_stock_qty=data.quantity;
                        var tax_rate_percentage=14;
                        var tax_rate=14;


                         $('#salesList').append("<tr>   <td><button type='button' id='deleting' name='record' class='btn btn-danger btn-xs'>Delete</td>      <td><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-plus Add_QTY' value='9'></button></td>    <td class='adjusting_quantity'contenteditable>1</td> <td><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-minus Minus_QTY'></button></td>    <td>"+product_name+"</td>  <td class='adjusting' contenteditable>"+Change_the_price+"</td>   <td>"+Change_the_price+"</td>  <td>"+in_stock_qty+"</td>  <td style='display: none'>"+product_database_id+"</td>  <td style='display: none'>"+cost_price+"</td>   <td style='display: none'>"+tax_rate+"</td>  <td style='display: none'>"+tax_rate+"</td>  <td style='display: none'>"+tax_rate_percentage+"</td>   <td style='display: none'>"+product_last_price+"</td>  <td style='display: none' class='my_dozens' contenteditable>0</td>  </tr>");

                     }
                         
                    //CALCULATING TOTALS AGAIN START
                     var table = document.getElementById("salesList"), sumVal = 0;

            for(var i = 1; i < table.rows.length; i++)
            {
                sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
            }
            $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

            $("#totals").val(sumVal);
            console.log("The Total Is:" + sumVal);

            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            const numberFormatter=new Intl.NumberFormat('en-us',{
                style:'currency',
                currency:'KES',
            });
            $("#totals_converted").val(numberFormatter.format(sumVal));
            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED

            $('#error_message').text("");
           // $("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //enable the search input
                 $('#search_data').val("");
                    $('#search_data').focus();
                   // CALCULATING TOTALS AGAIN END

                    },
                    error: function (xhr, status, error) {
                        // alert(xhr.responseText);
                        alert(error);
                        console.log(xhr.responseText);
                    }


                });

   
   

});

//BARCODE DETECT CODE END





        $('#search_data').autocomplete({

            source: "processing_pos/fetch.php",
            minLength: 1,
            select: function(event, ui)//MEANS WHEN THE ITEM IS SELECTED
            {
                $("#change_given").val("");
                $("#amount_tendered").val("");
                $("#post_transaction").prop('disabled',true);
                $("#multipayment_cash_given").val("");
                $("#multipayment_mpesa_given").val("");
                $("#post_multi_payment_transaction").prop('disabled',true);


                   //CHECKING IF THE PRODUCT EXISTS IN THE SALES TABLE START
               // my_checks="";
                table = document.getElementById("salesList");
                  var rows = table.rows;
                  for (var i = 1; i < rows.length; i++) {
                    var cols = rows[i].cells;
                    for (var c = 0; c < cols.length; c++) {
                      if (cols[c].innerText == ui.item.value) {
                        var my_checks=cols[4].innerHTML;
                        var The_price=cols[5].innerHTML; //THE PRICE
                         var my_checks8=cols[6].innerHTML; //THE SUB TOTAL
                         

                        var my_checks2=parseFloat(cols[2].innerHTML);//THE QUANTITY SPECIFIED
                        var adding_qty=my_checks2 + 1; //adding one to initial qty if the product exists
                         cols[2].innerHTML=adding_qty;
                          var final_qty=parseFloat(cols[5].innerHTML) * parseFloat(cols[2].innerHTML) ;

                      
                   
                         cols[6].innerHTML=final_qty;


                       //CALCULATING THE TOTALS AGAIN START
                          var table = document.getElementById("salesList"), sumVal = 0;
                    for(var i = 1; i < table.rows.length; i++)
                    {
                        sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
                    }
                    $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

                    $("#totals").val(sumVal.toFixed(2));

                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                    const numberFormatter=new Intl.NumberFormat('en-us',{
                        style:'currency',
                        currency:'KES',
                    });
                    $("#totals_converted").val(numberFormatter.format(sumVal.toFixed(2)));
                    // alert(sumVal);
                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                         //CALCULATIN THE TOTALS AGAIN END
                        


                      }

                    }
                  }

                 // return '';

                  //CHECKING IF THE PRODUCT EXISTS IN THE SALES TABLE END

                //CHECKING IF THE QTY OF THE SELECTED PRODUCT IS ZERO ..IF IT IS ZERO DONT ADD TO THE TABLE AND IF FALSE ADD TO THE TABLE
                if (ui.item.value5 <=0) {

                    var a="Insufficient Stock, in-stock QTY is "+ui.item.value5;
                     $.alert({
                    title:'Sorry !',
                    content: a,
                    type:'green',
                    autoClose:'ok|7000'
                });
                       // CLEARING THE AUTOCOMPLETE TEXTBOX
                    $("#search_data").autocomplete({
                        // ...
                        close: function(el) {
                            el.target.value = '';
                        }
                    });

                }
                else if(my_checks ==ui.item.value){

                //  var ab="Sorry,the product exists in the sales table.Please add the QTY";
                //      $.alert({
                //     title:'Sorry !',
                //     content: ab,
                //     type:'green',
                //     autoClose:'ok|7000'
                // });

                }
                else{
                    console.log("EVERYTHING IS OKEY TO SELL");
                
                
                $('#search_data').val(ui.item.value);
                $('#productName').val(ui.item.value);
                $('#description').val(ui.item.value7);
                $('#retailPrice').val(ui.item.value8);
                $('#costPrice').val(ui.item.value4);
                $('#qty').val(ui.item.value5);
                $('#lastPrice').val(ui.item.value6);
                $('#change_price').val(ui.item.value3).css('font-weight','bold');
                $('#tracking_id').val(ui.item.value2);
                $('#database_quantity').val(ui.item.value5);
                $('#database_id').val(ui.item.value2);
                $('#product_name').val(ui.item.value).css('font-weight','bold');
                $('#price_cost').val(ui.item.value4);
                $('#tax_rate').val(ui.item.value9);


                add_to_shopping_list();

               
                    // CLEARING THE AUTOCOMPLETE TEXTBOX
                    $("#search_data").autocomplete({
                        // ...
                        close: function(el) {
                            el.target.value = '';
                        }
                    });
                 

                }
            }
        }).data('ui-autocomplete')._renderItem = function(ul, item){
            return $("<li style='font-weight:bolder;font-size:15px'><span>&rarr;</span></li>")
               .data("item.autocomplete", item)
                .append(item.label)
                .appendTo(ul);

        };








        var allTotal=0;



        // Adding Quantity by button
        $(document).on('click', '.Add_QTY', function(e){
            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);


            //CLEARING THE TOTAL AND DUE FIELDS-IMPORTANT WHEN TOTAL ENTERED AND THEN QTY ADD/DEDUCTED
            $("#pay").val("");
            $("#due").val("");
            $("#due_converted").val("");

            var check_one=parseFloat($(this).parent().parent().find("td:nth-child(8)").text(),10);//Getting db qty
            var check_two=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10);//GETTING QTY SOLD
            // console.log("quantity sold"+check_two);
            // console.log("database qty"+check_one);
          
                if (check_two >= check_one){
                    $.alert({
              title:'Sorry !',
              content: "Insufficient Stock",
              type:'red',
              boxWidth:'400px',
              theme:'material',
              useBootstrap:false,
              autoClose:'ok|5000'
            });
                }else{
                // Adding QTY
                var t=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10);
                var r=t + 1;
                var y=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(r),10);

                //Getting sub-total ie quantity * product price
                var sub_total=parseFloat($(this).parent().parent().find("td:nth-child(6)").text(),10); //PRICE
                var p=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10); //QUANTITY
                var quantity_times_subtotal=sub_total * p;
                var y=parseFloat($(this).parent().parent().find("td:nth-child(7)").text(quantity_times_subtotal.toFixed(2)),10);

                //CALCULATING TOTAL TAX DUE
                var taxable_amount=parseFloat($(this).parent().parent().find("td:nth-child(7)").text(),10); //taxable Amount
                //var tax_quantity=parseInt($(this).parent().parent().find("td:nth-child(3)").text(),10); //QUANTITY
               // var final_tax=taxable_amount * tax_quantity;
                var tax_rate=parseFloat($(this).parent().parent().find("td:nth-child(13)").text(),10);
                var final_total=tax_rate*(taxable_amount /100);
               // 5*(1000/100)
                console.log("Amount"+taxable_amount);
                console.log("Rate"+tax_rate);
                console.log("results"+final_total);
                parseFloat($(this).parent().parent().find("td:nth-child(11)").text(final_total.toFixed(2)),10);


                //CALCULATING ALL TOTALS IN THE TABLE
                var table = document.getElementById("salesList"), sumVal = 0;

                for(var i = 1; i < table.rows.length; i++)
                {
                    sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
                }
                $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

                $("#totals").val(sumVal.toFixed(2));

                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                const numberFormatter=new Intl.NumberFormat('en-us',{
                    style:'currency',
                    currency:'KES',
                });
                $("#totals_converted").val(numberFormatter.format(sumVal.toFixed(2)));
                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED

            }
                    $('#search_data').val("");
                    $('#search_data').focus();
        });
        // Adding Quantity End






// Adding Quantity manually
        $('.table tbody').on('keyup','.adjusting_quantity',function(){

            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);

            var currow=$(this).closest('tr');
            var Quantity=currow.find('td:eq(2)').text();
            var retailPrice=currow.find('td:eq(5)').text();
            var retailPrice_converted=parseFloat(retailPrice);
            var Quantity_converted=parseFloat(Quantity);

            var DB_QTY=currow.find('td:eq(7)').text(); //DB QTY
            var ADDED_QTY=currow.find('td:eq(2)').text(); //ADDED QTY
            

            if (Quantity=="") {
                $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
               $('#error_message').text("Quantity cannot be empty");
            }else if(isNaN(Quantity)){
                $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Sorry ,invalid QTY detected");
            }else if(Quantity=="0"){
                $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Quantity cannot be Zero");
            }else if(Quantity < "0"){
                $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Quantity cannot Negative");
            }else if(parseFloat(ADDED_QTY) > parseFloat(DB_QTY)){
                $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                    $('#error_message').text("Insufficient Quantity");
                }
            else{
                //$("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //disable the search input
                $('#error_message').text("");
                var My_new_total=Quantity * parseFloat(retailPrice);
                    currow.find('td:eq(6)').text(""); //FIRST SET IT TO NULL
                    currow.find('td:eq(6)').text(My_new_total.toFixed(2));


                    var table = document.getElementById("salesList"), sumVal = 0;

                    for(var i = 1; i < table.rows.length; i++)
                    {
                        sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
                    }
                    $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

                    $("#totals").val(sumVal.toFixed(2));

                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                    const numberFormatter=new Intl.NumberFormat('en-us',{
                        style:'currency',
                        currency:'KES',
                    });
                    $("#totals_converted").val(numberFormatter.format(sumVal.toFixed(2)));
                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED

            }

        });









        // Deducting Quantity by button
        $(document).on('click', '.Minus_QTY', function(){

            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);

            //CLEARING THE TOTAL AND DUE FIELDS-IMPORTANT WHEN TOTAL ENTERED AND THEN QTY ADD/DEDUCTED
            $("#pay").val("");
            $("#due").val("");
            $("#due_converted").val("");

            var b=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10);
            if (b>1){
                // deducting QTY
                var t=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10);
                var r=t - 1;
                var y=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(r),10);

                //Getting sub-total ie quantity * product price
                var sub_total=parseFloat($(this).parent().parent().find("td:nth-child(6)").text(),10); //PRICE
                var p=parseFloat($(this).parent().parent().find("td:nth-child(3)").text(),10); //QUANTITY
                var quantity_times_subtotal=sub_total * p;
                var y=parseFloat($(this).parent().parent().find("td:nth-child(7)").text(quantity_times_subtotal.toFixed(2)),10);

                //CALCULATING TOTAL TAX DUE
                var taxable_amount=parseFloat($(this).parent().parent().find("td:nth-child(7)").text(),10); //taxable Amount
                //var tax_quantity=parseInt($(this).parent().parent().find("td:nth-child(3)").text(),10); //QUANTITY
                // var final_tax=taxable_amount * tax_quantity;
                var tax_rate=parseFloat($(this).parent().parent().find("td:nth-child(13)").text(),10);
                var final_total=tax_rate*(taxable_amount /100);
                // 5*(1000/100)
                console.log("Amount"+taxable_amount);
                console.log("Rate"+tax_rate);
                console.log("results"+final_total);
                parseFloat($(this).parent().parent().find("td:nth-child(11)").text(final_total),10);



                var table = document.getElementById("salesList"), sumVal = 0;

                for(var i = 1; i < table.rows.length; i++)
                {
                    sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
                }
                $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

                $("#totals").val(sumVal);

                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                const numberFormatter=new Intl.NumberFormat('en-us',{
                    style:'currency',
                    currency:'KES',
                });
                $("#totals_converted").val(numberFormatter.format(sumVal));
                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED



            }else{
                $.alert({
                    title:'Sorry !',
                    content: 'Quantity cannot be zero.!!',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }
             $('#search_data').val("");
                    $('#search_data').focus();
        });
        // Deducting Quantity End








//EVENT LISTENER FOR AMOUNT TENDERED
 $(function(){

            $('#amount_tendered').on("keydown keyup",total);

            function total(){
                var sum=(  Number($('#amount_tendered').val()) -  Number($('#totals').val())  );
                if(Number($('#amount_tendered').val()) < Number($('#totals').val())){
                    $("#post_transaction").prop('disabled',true) //disable the print button code
                    $("#change_given").val("");
                    

                }else if($("#totals").val()==0){
                $("#change_given").val("");
                $("#post_transaction").prop('disabled',true);
            }
                else{
                   var BALANCE=(  Number($('#amount_tendered').val()) -  Number($('#totals').val())  );
                    var temp_variable_two = $("#change_given").val(BALANCE);
                    $("#post_transaction").prop('disabled',false) //Re-enable the button code
                }


            }
        });











        // INSERTING THE SALES TO DB
        $(document).on('click', '#post_transaction', function() {
             var dateValue = $('#back_dated_date').val();
             if (!dateValue) {
                   
                          $.alert({
                    title:'Message !',
                    content: 'Please select a date',
                    type:'red',
                    autoClose:'ok|3000'
                });
                    // Terminate the program by returning or stopping further execution
                    return; 
                }
            $("#post_transaction").prop('disabled',true);
                $("#post_transaction").text("Posting..");
                
                var table_data = [];

                $("#salesList tbody tr").each(function (row, tr) {

                    var sub = {

                        'qty': $(tr).find('td:eq(2)').text(),
                        'pname': $(tr).find('td:eq(4)').text(),
                        'price': $(tr).find('td:eq(5)').text(),
                        'sub_tot': $(tr).find('td:eq(6)').text(),
                        'db_qty': $(tr).find('td:eq(7)').text(),
                        'db_id': $(tr).find('td:eq(8)').text(),
                        'db_buying_price': $(tr).find('td:eq(9)').text(),
                        'total_tax': $(tr).find('td:eq(10)').text(),
                        'tax_rate': $(tr).find('td:eq(12)').text(),

                    };
                    table_data.push(sub);
                });
                                                            
                $.ajax({
                    type: "POST",
                    url: "processing_pos/sales_backdate2.php",
                    dataType: "text",
                    data: {
                        totals: $("#totals").val(),
                        payment_mode:$("#the_payment_mode").val(),
                        amount_tendered:$("#amount_tendered").val(),
                        change_given:$("#change_given").val(),
                        dateValue:dateValue,
                        data: table_data,
                    },
                    success: function (data) {


                        $x = data;
                        console.log($x);

                         $.alert({
                    title:'Success !',
                    content: 'Transaction Posted',
                    type:'green',
                    autoClose:'ok|3000'
                });

                         setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);
                      

                  //  window.location = "print.php?Last_Insert_Id=" + $x;
                    },
                    error: function (xhr, status, error) {
                        // alert(xhr.responseText);
                        alert(error);
                        console.log(xhr.responseText);
                    }


                });
          
        });






        //Deleting
        $(document).on('click', '#deleting', function(e){

            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);

           
            var zz=parseFloat($(this).parent().parent().find("td:nth-child(7)").text(),10);
            var yy=parseFloat($(this).parent().parent().find("td:nth-child(11)").text(),10);//to get total tax
            console.log(zz);
            var p=$("#totals").val();
            console.log(p);
            var t=p - zz;
            console.log(t);
            $("#totals").val(t);
            $(this).closest('tr').remove();

  var table = document.getElementById("salesList"), sumVal = 0;

            for(var i = 1; i < table.rows.length; i++)
            {
                sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
            }
            $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

            $("#totals").val(sumVal);
            console.log("The Total Is:" + sumVal);

            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            const numberFormatter=new Intl.NumberFormat('en-us',{
                style:'currency',
                currency:'KES',
            });
            $("#totals_converted").val(numberFormatter.format(sumVal));
            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED

            $('#error_message').text("");
           // $("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //enable the search input
                 $('#search_data').val("");
                    $('#search_data').focus();
        });






        //CHANGING THE PRICE
        $('.table tbody').on('keyup','.adjusting',function(){

            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);

            var currow=$(this).closest('tr');
            var retailPrice=currow.find('td:eq(5)').text();
            var Quantity=currow.find('td:eq(2)').text();
            var subTotal=currow.find('td:eq(6)').text();
            var LastPrice=currow.find('td:eq(13)').text();
            var TOTAL_TAX=currow.find('td:eq(11)').text();
            var TOTAL_TAX2=currow.find('td:eq(9)').text();
            var grand_total=$("#totals").val();

            var RETAIL_PRICE=parseFloat(retailPrice);
            var LAST_PRICE=parseFloat(LastPrice);

//checking if the selling price is lower than last price or the S.P is empty at runtime
            if (LAST_PRICE>RETAIL_PRICE) {

                $('#error_message').text("Price too low");
                $("#post_transaction").prop('disabled',true); //enable the post input
                $("#search_data").prop('disabled',true); //enable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
            }else if(retailPrice == ''){
                $('#error_message').text("Price cannot be empty");
               $("#post_transaction").prop('disabled',true); //enable the post input
                $("#search_data").prop('disabled',true); //enable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
            }else if(isNaN(retailPrice)){
                $('#error_message').text("Invalid amount detected");
               $("#post_transaction").prop('disabled',true); //enable the post input
                $("#search_data").prop('disabled',true); //enable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
            }
            else{
                
                $('#error_message').text("");
                $("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //enable the search input
                
                   var t=retailPrice * Quantity;
            currow.find('td:eq(6)').text(t.toFixed(2));
            //currow.find('td:eq(10)').text(t);

           

            var table = document.getElementById("salesList"), sumVal = 0;

            for(var i = 1; i < table.rows.length; i++)
            {
                sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
            }
            $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

            $("#totals").val(sumVal);
            console.log("The Total Is:" + sumVal);

            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            const numberFormatter=new Intl.NumberFormat('en-us',{
                style:'currency',
                currency:'KES',
            });
            $("#totals_converted").val(numberFormatter.format(sumVal));
            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            }

         


        });










   $('.table tbody').on('keyup','.adjusting2',function(){

            $("#multipayment_cash_given").val("");
            $("#multipayment_mpesa_given").val("");
            $("#change_given").val("");
            $("#post_multi_payment_transaction").prop('disabled',true);
            $("#amount_tendered").val("");
            $("#post_transaction").prop('disabled',true);

            var currow=$(this).closest('tr');
            var retailPrice=currow.find('td:eq(5)').text();
            var Quantity=currow.find('td:eq(2)').text();
            var subTotal=currow.find('td:eq(6)').text();
            var LastPrice=currow.find('td:eq(13)').text();
            var TOTAL_TAX=currow.find('td:eq(11)').text();
            var TOTAL_TAX2=currow.find('td:eq(9)').text();
            var grand_total=$("#totals").val();

            var RETAIL_PRICE=parseFloat(retailPrice);
            var LAST_PRICE=parseFloat(LastPrice);

            var SELLING_PRICE=currow.find('td:eq(9)').text();
            

            if(isNaN(SELLING_PRICE)){
                $('#error_message').text("Invalid amount detected");
               $("#post_transaction").prop('disabled',true); //enable the post input
                $("#post_multi_payment_transaction").prop('disabled',true);
                $("#search_data").prop('disabled',true); //enable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
            }
            else{
                
                $('#error_message').text("");
                $("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //enable the search input
                 $("#post_multi_payment_transaction").prop('disabled',false);
                
                   var t=retailPrice * Quantity;
            currow.find('td:eq(6)').text(t.toFixed(2));
            //currow.find('td:eq(10)').text(t);

           

            var table = document.getElementById("salesList"), sumVal = 0;

            for(var i = 1; i < table.rows.length; i++)
            {
                sumVal = sumVal + parseFloat(table.rows[i].cells[6].innerHTML);
            }
            $("#totals").val(""); //SET TOTAL TO NULL FIRST TO PREVENT STALE DATA

            $("#totals").val(sumVal);
            console.log("The Total Is:" + sumVal);

            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            const numberFormatter=new Intl.NumberFormat('en-us',{
                style:'currency',
                currency:'KES',
            });
            $("#totals_converted").val(numberFormatter.format(sumVal));
            // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
            }

         


        });





















        function add_to_shopping_list(){
            //IMPORTANT IN AN EVENT WHEN AFTER INPUTTING AMOUNT THE USER CONTINUES TO SELL
            //$("#process_payment").prop('disabled',true) //disable the print button code
            //$("#process_payment2").prop('disabled',true) //disable the print button code
           // $("#due").val("");
           // $("#pay").val("");
           // $("#due_converted").val("");

            //IMPORTANT IN AN EVENT WHEN AFTER INPUTTING AMOUNT THE USER CONTINUES TO SELL

            var testing_condition_two=Number($('#change_price').val());
            var testing_condition_one=Number($('#lastPrice').val());

            if (testing_condition_two < testing_condition_one){
                $.alert({
                    title:'Sorry !',
                    content: 'The Price is too low !!',
                    type:'green',
                    autoClose:'ok|3000'
                });
            }
            else {

                //TAX CALCULATION
                var amount=$("#retailPrice").val();
                var rate=$("#tax_rate").val();
                var divider=100;
                var FinalCalculation=(amount / divider)*rate;
                var VatAmount=Math.ceil(FinalCalculation);
                //TAX CALCULATION
                console.log("The amount is "+ amount );
                console.log("The Rate is "+ rate );
                console.log("The Divider is "+ divider );
                console.log("TheComputation is "+ amount + " / "+ divider + " * "+ rate + " = "+ FinalCalculation);

                var product = {
                    productname: $("#productName").val(),
                    description: $("#description").val(),
                    retailPrice: $("#retailPrice").val(),
                    costPrice: $("#costPrice").val(),
                    quantity: $("#qty").val(),
                    changed_price:$("#change_price").val(),
                    tracking_id:$("#tracking_id").val(),
                    database_quantity:$("#database_quantity").val(),
                    lastPrice:$("#lastPrice").val(),
                    database_id:$("#database_id").val(),
                    price_cost:$("#price_cost").val(),

                    tax_rate:VatAmount,
                    tax_rate_percentage:rate,

                };

                addRow(product);


                function addRow(product) {

                    var allTotal=0;
                    var allTotal_two=0;
                    var $tableB = $("#salesList tbody"); //means append the data to the tbody tag in the                                            table with id frmProduct
                    var $row = $(
                        "<tr>" +
                        "<td style='width:100px;'><button type='button' id='deleting' name='record' class='btn btn-danger btn-xs'>Delete</td>" +
                        "<td style='width:50px;'><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-plus Add_QTY' value='9'></button></td>" +
                        "<td style='width:50px;' class='adjusting_quantity'contenteditable>1</td>" +
                        "<td style='width:50px;'><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-minus Minus_QTY'></button></td>" +
                        "<td style='font-size:15px;width:220px;'>" + product.productname + "</td>" +
                        "<td style='width:100px;' class='adjusting' contenteditable>" + product.changed_price + "</td>" +
                        "<td style='width:100px;display:none;'>" + product.changed_price + "</td>" +//Duplicate to get subtotal at run time befor increasing qty
                        "<td style='width:100px;display: none;'>" + product.database_quantity + "</td>" +


                        "<td style='display: none'>" + product.database_id + "</td>" +
                        "<td class='adjusting2' contenteditable>" + product.price_cost + "</td>" +
                        "<td style='display: none'>" + product.tax_rate + "</td>" + //DISABLE
                        "<td style='display: none'>" + product.tax_rate + "</td>" +// DISABLE DUPLICATE TO HAVE INITIAL TAX AMOUNT TO EASE CALCULATION ON QTY INCREASE OR DECREASE
                        "<td style='display: none'>" + product.tax_rate_percentage+"</td>" +//DISABLE
                        "<td style='display: none'>" + product.lastPrice+"</td>" +
                        "<td style='display: none' class='my_dozens' contenteditable>0</td>" +

                        "</tr>"
                    );
                    $row.data("productname", product.productname);
                    $row.data("changed_price", product.changed_price);
                    $row.data("changed_price", product.changed_price);//Duplicate to get subtotal at run time before increasing qty
                    $row.data("database_quantity", product.database_quantity);
                    $row.data("database_id", product.database_id);
                    $row.data("price_cost", product.price_cost);
                    $row.data("tax_rate", product.tax_rate);
                    $row.data("tax_rate", product.tax_rate);
                    $row.data("tax_rate_percentage", product.tax_rate_percentage);
                    $row.data("lastPrice", product.lastPrice);
                    $tableB.append($row);

                    // AUTO CALCULATING THE TOTALS ORIGINAL
                    var temp_variable = $("#totals").val();
                    allTotal = Number(product.changed_price) + Number(temp_variable);
                    $("#totals").val(allTotal);
                    // AUTO CALCULATING THE TOTALS ORIGINAL


                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                    const numberFormatter=new Intl.NumberFormat('en-us',{
                        style:'currency',
                        currency:'KES',
                    });
                    var temp_variable_two =$("#totals").val();
                    allTotal_two = Number(temp_variable_two);
                    $("#totals_converted").val(numberFormatter.format(allTotal_two));
                    // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED

  //AUTO-SCROLLING TO THE BOTTOM OF THE TABLE
                    var myDiv = document.getElementById("myDiv");
    myDiv.scrollTop = myDiv.scrollHeight;

                    $("#productName").val("");
                    $("#description").val("");
                    $("#retailPrice").val("");
                    $("#costPrice").val("");
                    $("#qty").val("");
                    $("#lastPrice").val("");
                    $("#change_price").val("");
                    $("#tracking_id").val("");
                    $("#database_quantity").val("");
                    $("#database_id").val("");
                    $("#product_name").val("");
                    $("#price_cost").val("");
                    $("#tax_rate").val("");
                    $('#search_data').val("");
                    $('#search_data').focus();

                }
            }

        }


        // EVENT_LISTENER FOR PAYMENT MODE
        $( "#the_payment_mode" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
             console.log("xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx");
            if (selected_item==="MULTI-PAYMENT"){
                //alert("okkk");
                 //$("#amount_tendered").val("");
                $("#change_given").val("");
                $("#amount_tendered").val("");
                $("#amount_tendered_div").hide();
                $("#multipayment_div").show();
                $("#post_cash_or_mpesa_payment").hide();
                $("#post_multi_payment").show();
                $("#multipayment_cash_given").val("");
                $("#multipayment_mpesa_given").val("");
                $("#post_multi_payment_transaction").prop('disabled',true); //enable the search input

            }else if(selected_item==="DOUBLE"){
                //alert("okkk");
                 //$("#amount_tendered").val("");
                $("#post_cash_or_mpesa_payment").hide();
                $("#change_given").val("");
                $("#amount_tendered").val("");
                $("#amount_tendered_div").hide();
                $("#double_payment_div").show();
                 $("#multipayment_div").hide();
               
                $("#post_multi_payment").hide();
                $("#post_double_payment").show();
                $("#multipayment_cash_given").val("");
                $("#multipayment_mpesa_given").val("");
                  $("#double_payment_one_value").val("");
                $("#double_payment_two_value").val("");
                $("#post_double_payment_transaction").prop('disabled',true); //enable the search input

            }
            else{
                $("#multipayment_div").hide();
                $("#change_given").val("");
               $("#amount_tendered").val("");
                $("#amount_tendered_div").show();
                $("#post_cash_or_mpesa_payment").show();
                $("#post_multi_payment").hide();
            }
           

        });



               // EVENT_LISTENER FOR PAYMENT MODE multipayment
        $( "#the_payment_mode2" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
             console.log(selected_item);
             $("#multipayment_payment_mode_select").html(selected_item + " Amount");
            // if (selected_item==="MULTI-PAYMENT"){
            //     //alert("okkk");
            //      //$("#amount_tendered").val("");
            //     $("#change_given").val("");
            //     $("#amount_tendered").val("");
            //     $("#amount_tendered_div").hide();
            //     $("#multipayment_div").show();
            //     $("#post_cash_or_mpesa_payment").hide();
            //     $("#post_multi_payment").show();
            //     $("#multipayment_cash_given").val("");
            //     $("#multipayment_mpesa_given").val("");
            //     $("#post_multi_payment_transaction").prop('disabled',true); //enable the search input

            // }else{
            //     $("#multipayment_div").hide();
            //     $("#change_given").val("");
            //    $("#amount_tendered").val("");
            //     $("#amount_tendered_div").show();
            //     $("#post_cash_or_mpesa_payment").show();
            //     $("#post_multi_payment").hide();
            // }
           

        });








            //ADDIN DOZENS
         $(document).on('click', '.Minus_QTY', function(){


             });





       







        // INSERTING THE SALES TO DB (MULTI-PAYMENT)
        $(document).on('click', '#post_multi_payment_transaction', function() {
               var dateValue = $('#back_dated_date').val();
             if (!dateValue) {
                   
                          $.alert({
                    title:'Message !',
                    content: 'Please select a date',
                    type:'red',
                    autoClose:'ok|3000'
                });
                    // Terminate the program by returning or stopping further execution
                    return; 
                }
            var THE_AMOUNT_ONE=$("#payment_mode_one_value").val().trim();
            var THE_AMOUNT_TWO=$("#payment_mode_two_value").val().trim(); //BANK PAYMENTS DINT CHANGE THE NAMING
            var THE_AMOUNT_THREE=$("#payment_mode_three_value").val().trim();//MPESA PAYMENTS
             var PAYMENT_MODE_ONE=$("#payment_mode_one_label").html();
              var PAYMENT_MODE_TWO=$("#payment_mode_two_label").html();
               var PAYMENT_MODE_THREE=$("#payment_mode_three_label").html();
            var THE_TOTALS_ALL= $("#totals").val();
            var CONCLUSIVE_AMOUNTS=parseFloat(THE_AMOUNT_ONE) + parseFloat(THE_AMOUNT_TWO) + parseFloat(THE_AMOUNT_THREE);
            if (THE_AMOUNT_ONE=="") {
                     $.alert({
                    title:'Sorry !',
                    content: 'Amount one cannot be empty',
                    type:'red',
                    autoClose:'ok|3000'
                });
                     $("#change_given").val("");
            }else if (THE_AMOUNT_TWO=="") {
                     $.alert({
                    title:'Sorry !',
                    content: 'Amount two cannot be empty',
                    type:'red',
                    autoClose:'ok|3000'
                });
                     $("#change_given").val("");
            }
           
            else if (THE_AMOUNT_THREE=="") {
                     $.alert({
                    title:'Sorry !',
                    content: 'Amount three cannot be empty',
                    type:'red',
                    autoClose:'ok|3000'
                });
                     $("#change_given").val("");
            }  
            else if (parseFloat(CONCLUSIVE_AMOUNTS) > parseFloat(THE_TOTALS_ALL) ) {
                     $.alert({
                    title:'Sorry !',
                    content: 'You cannot have an over-payment',
                    type:'red',
                    autoClose:'ok|5000'
                });
                     $("#change_given").val("");
            }
            else if(parseFloat(THE_AMOUNT_ONE) - parseFloat(THE_AMOUNT_ONE) !=0){
                        $.alert({
                    title:'Sorry !',
                    content: 'Enter valid figures in amount one',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }else if(parseFloat(THE_AMOUNT_TWO) - parseFloat(THE_AMOUNT_TWO) !=0){
                        $.alert({
                    title:'Sorry !',
                    content: 'Enter valid figures in amount two',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }else if(parseFloat(THE_AMOUNT_THREE) - parseFloat(THE_AMOUNT_THREE) !=0){
                        $.alert({
                    title:'Sorry !',
                    content: 'Enter valid figures in amount three',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }

            else{
            $("#post_multi_payment_transaction").prop('disabled',true);
                $("#post_multi_payment_transaction").text("Posting..");
                
                var table_data = [];

                $("#salesList tbody tr").each(function (row, tr) {

                    var sub = {

                        'qty': $(tr).find('td:eq(2)').text(),
                        'pname': $(tr).find('td:eq(4)').text(),
                        'price': $(tr).find('td:eq(5)').text(),
                        'sub_tot': $(tr).find('td:eq(6)').text(),
                        'db_qty': $(tr).find('td:eq(7)').text(),
                        'db_id': $(tr).find('td:eq(8)').text(),
                        'db_buying_price': $(tr).find('td:eq(9)').text(),
                        'total_tax': $(tr).find('td:eq(10)').text(),
                        'tax_rate': $(tr).find('td:eq(12)').text(),

                    };
                    table_data.push(sub);
                });
                                                            
                $.ajax({
                    type: "POST",
                    url: "processing_pos/sales_multipayment3.php",
                    dataType: "text",
                    data: {
                        totals: $("#totals").val(),
                        THE_AMOUNT_ONE:THE_AMOUNT_ONE,
                        THE_AMOUNT_TWO:THE_AMOUNT_TWO,
                        THE_AMOUNT_THREE:THE_AMOUNT_THREE,
                        PAYMENT_MODE_ONE:PAYMENT_MODE_ONE,
                        PAYMENT_MODE_TWO:PAYMENT_MODE_TWO,
                        PAYMENT_MODE_THREE:PAYMENT_MODE_THREE,
                        dateValue:dateValue,
                        data: table_data,
                    },
                    success: function (data) {


                        $x = data;
                        console.log($x);

                                     $.alert({
                    title:'Success !',
                    content: 'Transaction Posted',
                    type:'green',
                    autoClose:'ok|3000'
                });

                         setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);

                      // location.reload();

                   // window.location = "print_multipayment.php?Last_Insert_Id=" + $x;
                    },
                    error: function (xhr, status, error) {
                        // alert(xhr.responseText);
                        alert(error);
                        console.log(xhr.responseText);
                    }


                });
          }
        });








  // INSERTING THE SALES TO DB (DOUBLE-PAYMENT)
        $(document).on('click', '#post_double_payment_transaction', function() {
              var dateValue = $('#back_dated_date').val();
             if (!dateValue) {
                   
                          $.alert({
                    title:'Message !',
                    content: 'Please select a date',
                    type:'red',
                    autoClose:'ok|3000'
                });
                    // Terminate the program by returning or stopping further execution
                    return; 
                }
            var THE_AMOUNT_ONE=$("#double_payment_one_value").val().trim();
            var THE_AMOUNT_TWO=$("#double_payment_two_value").val().trim(); //BANK PAYMENTS DINT CHANGE THE NAMING
            
             var PAYMENT_MODE_ONE=$("#double_payment_one_label").html();
              var PAYMENT_MODE_TWO=$("#double_payment_two_label").html();
              
            var THE_TOTALS_ALL= $("#totals").val();
            var CONCLUSIVE_AMOUNTS=parseFloat(THE_AMOUNT_ONE) + parseFloat(THE_AMOUNT_TWO);
            if (THE_AMOUNT_ONE=="") {
                     $.alert({
                    title:'Sorry !',
                    content: 'Amount one cannot be empty',
                    type:'red',
                    autoClose:'ok|3000'
                });
                     $("#change_given").val("");
            }else if (THE_AMOUNT_TWO=="") {
                     $.alert({
                    title:'Sorry !',
                    content: 'Amount two cannot be empty',
                    type:'red',
                    autoClose:'ok|3000'
                });
                     $("#change_given").val("");
            }
            
            else if (parseFloat(CONCLUSIVE_AMOUNTS) > parseFloat(THE_TOTALS_ALL) ) {
                     $.alert({
                    title:'Sorry !',
                    content: 'You cannot have an over-payment',
                    type:'red',
                    autoClose:'ok|5000'
                });
                     $("#change_given").val("");
            } else if (parseFloat(CONCLUSIVE_AMOUNTS) < parseFloat(THE_TOTALS_ALL) ) {
                     $.alert({
                    title:'Sorry !',
                    content: 'Insufficient amounts to pay the bill',
                    type:'red',
                    autoClose:'ok|5000'
                });
                     $("#change_given").val("");
            }
            else if(parseFloat(THE_AMOUNT_ONE) - parseFloat(THE_AMOUNT_ONE) !=0){
                        $.alert({
                    title:'Sorry !',
                    content: 'Enter valid figures in amount one',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }else if(parseFloat(THE_AMOUNT_TWO) - parseFloat(THE_AMOUNT_TWO) !=0){
                        $.alert({
                    title:'Sorry !',
                    content: 'Enter valid figures in amount two',
                    type:'red',
                    autoClose:'ok|3000'
                });
            }

            else{
            $("#post_double_payment_transaction").prop('disabled',true);
                $("#post_double_payment_transaction").text("Posting..");
                
                var table_data = [];

                $("#salesList tbody tr").each(function (row, tr) {

                    var sub = {

                        'qty': $(tr).find('td:eq(2)').text(),
                        'pname': $(tr).find('td:eq(4)').text(),
                        'price': $(tr).find('td:eq(5)').text(),
                        'sub_tot': $(tr).find('td:eq(6)').text(),
                        'db_qty': $(tr).find('td:eq(7)').text(),
                        'db_id': $(tr).find('td:eq(8)').text(),
                        'db_buying_price': $(tr).find('td:eq(9)').text(),
                        'total_tax': $(tr).find('td:eq(10)').text(),
                        'tax_rate': $(tr).find('td:eq(12)').text(),

                    };
                    table_data.push(sub);
                });
                                                            
                $.ajax({
                    type: "POST",
                    url: "processing_pos/sales_double_payment8.php",
                    dataType: "text",
                    data: {
                        totals: $("#totals").val(),
                        THE_AMOUNT_ONE:THE_AMOUNT_ONE,
                        THE_AMOUNT_TWO:THE_AMOUNT_TWO,
                        PAYMENT_MODE_ONE:PAYMENT_MODE_ONE,
                        PAYMENT_MODE_TWO:PAYMENT_MODE_TWO,
                        dateValue:dateValue,
                        data: table_data,
                    },
                    success: function (data) {


                        $x = data;
                        console.log($x);

                                     $.alert({
                    title:'Success !',
                    content: 'Transaction Posted',
                    type:'green',
                    autoClose:'ok|3000'
                });

                         setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);

                      // location.reload();

                   // window.location = "print_multipayment.php?Last_Insert_Id=" + $x;
                    },
                    error: function (xhr, status, error) {
                        // alert(xhr.responseText);
                        alert(error);
                        console.log(xhr.responseText);
                    }


                });
          }
        });













//EVENT LISTENER FOR CASH AND MPESA
 $(function(){

            $('#payment_mode_one_value,#payment_mode_two_value,#payment_mode_three_value').on("keydown keyup",total);

            function total(){
                var sum=(  Number($('#payment_mode_one_value').val()) +  Number($('#payment_mode_two_value').val())  +  Number($('#payment_mode_three_value').val())  );

                if(sum < Number($('#totals').val())){
                   $("#post_multi_payment_transaction").prop('disabled',true);
                    $("#change_given").val("");
                    $("#amount_tendered").val("");
                    //$("#change_given").val("");

                    

                }else if($("#totals").val()==0){
                $("#change_given").val("");
                $("#post_multi_payment_transaction").prop('disabled',true);
            }
                else{
                   var BALANCE=(sum -  Number($('#totals').val())  );
                    var temp_variable_two = $("#change_given").val(BALANCE);
                     $("#post_multi_payment_transaction").prop('disabled',false);
                }


            }
        });





//FOR DOUBLE PAYMENTS
  $(function(){

            $('#double_payment_one_value,#double_payment_two_value').on("keydown keyup",total);

            function total(){
                var sum=(  Number($('#double_payment_one_value').val()) +  Number($('#double_payment_two_value').val())  );

                if(sum < Number($('#totals').val())){
                   $("#post_double_payment_transaction").prop('disabled',true);
                    $("#change_given").val("");
                    $("#amount_tendered").val("");
                    //$("#change_given").val("");

                    

                }else if($("#totals").val()==0){
                $("#change_given").val("");
                $("#post_double_payment_transaction").prop('disabled',true);
            }
                else{
                   var BALANCE=(sum -  Number($('#totals').val())  );
                    var temp_variable_two = $("#change_given").val(BALANCE);
                     $("#post_double_payment_transaction").prop('disabled',false);
                }


            }
        });










    });
</script>



