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


    </style>

</head>
<body >
    <a href="product.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>
<!-- LINK TO GO BACK TO HOME PAGEVIA HOT LINK -->

            <a href="product.php" id="home_page">Home</a>
         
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
                <th style="width: 130px;font-size: 14px;">Remove</th>
                <th style="width: 50px;font-size: 14px;">Add</th>
                <th style="width: 50px;font-size: 14px;">QTY</th>
                <th style="width: 50px;font-size: 14px;">Less</th>
                <th style="width: 220px;font-size: 14px;">Product Name</th>
                <!--                <th>Category</th>-->
                <!--                <th>Brand</th>-->
                <th style="width: 100px;font-size: 14px;">Retail Price</th>
                <th style="width: 100px;font-size: 14px;">Cost Price</th>
                <th style="width: 100px;font-size: 14px;display: none;">Stock QTY</th>

                <th style="display: none">Id</th>
                <th style="display: none">B.P</th>
                <th style="display: none">VAT TOTAL</th> <!-- DISABLE -->
                <th style="display: none">VAT</th> <!-- DISABLE -->
                <th style="display: none">RATE</th> <!-- DISABLE -->
                <th style="width: 17px;font-size: 14px;display: none;">LAST PRICE</th>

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
                                    <?php
                              $query = "SELECT * FROM customers ORDER BY id";
                              $result = mysqli_query($conn, $query);

                                      ?>
                <div class="form-group" align="left" id="amount_tendered_div">
                    <label style="color: white;font-weight: bolder;font-size: 15">Client Name</label>
                  


                         <select class="form-control" id="client_name" name="client_name">
                              <?php
                                     while ($rows=$result->fetch_assoc()){
                                         $clients_list=$rows['name'];
                                         echo "<option value='$clients_list'>$clients_list</option>";
                                     }
                                 ?>       
                              </select>


                </div>
              <!--    <div class="form-group" align="left" id="multipayment_div" style="display: none;">
                    <label style="color: white;font-weight: bolder;font-size: 15">Cash Paid</label>
                    <input type="text" class="form-control" id="multipayment_cash_given" name="multipayment_cash_given" style="font-size: larger;font-weight: bolder;font-size: 20px">
                     <label style="color: white;font-weight: bolder;font-size: 15">MPESA Paid</label>
                    <input type="text" class="form-control" id="multipayment_mpesa_given" name="multipayment_mpesa_given" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div> -->
                <div class="form-group" align="left" style="display: none;">
                    <label style="color: white;font-weight: bolder;font-size: 15">Change</label>
                    <input type="text" class="form-control" id="change_given" name="change_given" disabled="true" style="font-size: larger;font-weight: bolder;font-size: 20px">
                </div>
               
                <div class="form-group" style="display:none;">
                      <label for="inputState" style="color: white;">Payment Mode</label><br>
                      <select class="form-control" style="font-weight: bolder;" id="the_payment_mode">
                        <option value="DELIVERY">DELIVERY</option>
                      </select>
                  </div>
                   <div class="form-group" align="left">
                    <label style="color: white;font-weight: bolder;font-size: 15">Select Date</label>
                    <input type="date" class="form-control" id="back_dated_date" name="back_dated_date" >
                </div>

                <br>
                <div class="form-group" align="left" id="post_cash_or_mpesa_payment" style="font-weight: bolder;">
                    <button type="button" class="btn btn-danger btn-sm glyphicon glyphicon-print" id="post_transaction" style="font-weight: bolder;" > POST</button>
                </div>
                <!--  <div class="form-group" align="left" id="post_multi_payment" style="font-weight: bolder;display: none;">
                    <button type="button" class="btn btn-danger btn-sm glyphicon glyphicon-print" id="post_multi_payment_transaction" style="font-weight: bolder;" >POST Multi-Payment</button>
                </div> -->
              
                  

                  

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
       // $("#post_transaction").prop('disabled',true); //disable the post input
        $('#search_data').focus();
       // $("#change_given").val("");
        //$("#amount_tendered").val("");
        // Datatables initialization
        $("#mytable").DataTable({"lengthMenu": [ 5, 10, 25, 50, 75, 100 ]});
        // Datatables initialization End

     
    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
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




        $('#search_data').autocomplete({

            source: "processing_pos/fetch.php",
            minLength: 1,
            select: function(event, ui)//MEANS WHEN THE ITEM IS SELECTED
            {
               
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

                }else{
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
            
        });
        // Adding Quantity End






// Adding Quantity manually
        $('.table tbody').on('keyup','.adjusting_quantity',function(){
            var currow=$(this).closest('tr');
            var Quantity=currow.find('td:eq(2)').text();
            var retailPrice=currow.find('td:eq(5)').text();
            var retailPrice_converted=parseFloat(retailPrice);
            var Quantity_converted=parseFloat(Quantity);

            var DB_QTY=currow.find('td:eq(7)').text(); //DB QTY
            var ADDED_QTY=currow.find('td:eq(2)').text(); //ADDED QTY
            

            if (Quantity=="") {
              //  $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
               $('#error_message').text("Quantity cannot be empty");
            }else if(isNaN(Quantity)){
               // $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Sorry ,invalid QTY detected");
            }else if(Quantity=="0"){
              //  $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Quantity cannot be Zero");
            }else if(Quantity < "0"){
              //  $("#post_transaction").prop('disabled',true); //disable the post input
                $("#search_data").prop('disabled',true); //disable the search input
                $("#totals").val("0");
                $("#totals_converted").val("0.00");
                $('#error_message').text("Quantity cannot Negative");
            }else if(parseFloat(ADDED_QTY) > parseFloat(DB_QTY)){
             //   $("#post_transaction").prop('disabled',true); //disable the post input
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
        });
        // Deducting Quantity End








//EVENT LISTENER FOR AMOUNT TENDERED
 // $(function(){

 //            $('#amount_tendered').on("keydown keyup",total);

 //            function total(){
 //                var sum=(  Number($('#amount_tendered').val()) -  Number($('#totals').val())  );
 //                if(Number($('#amount_tendered').val()) < Number($('#totals').val())){
 //                    $("#post_transaction").prop('disabled',true) //disable the print button code
 //                    $("#change_given").val("");
                    

 //                }else if($("#totals").val()==0){
 //                $("#change_given").val("");
 //                $("#post_transaction").prop('disabled',true);
 //            }
 //                else{
 //                   var BALANCE=(  Number($('#amount_tendered').val()) -  Number($('#totals').val())  );
 //                    var temp_variable_two = $("#change_given").val(BALANCE);
 //                    $("#post_transaction").prop('disabled',false) //Re-enable the button code
 //                }


 //            }
 //        });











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

            var MY_CLINT_NAME=$("#client_name").val();
            if (MY_CLINT_NAME==""){
                 $.alert({
                    title:'Sorry !',
                    content: 'Please enter the client name !!',
                    type:'red',
                    autoClose:'ok|5000'
                });
            }else{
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
                    url: "processing_pos/delivery3.php",
                    dataType: "text",
                    data: {
                        totals: $("#totals").val(),
                        payment_mode:$("#the_payment_mode").val(),
                        client_name:$("#client_name").val(),
                         dateValue:dateValue,
                        data: table_data,
                    },
                    success: function (data) {


                        $x = data;
                        console.log($x);

                                     $.alert({
                    title:'Success !',
                    content: 'Delivery Posted',
                    type:'green',
                    autoClose:'ok|3000'
                });

                         setTimeout(function() {
    // Code to execute after 2 seconds
     location.reload();
}, 2000);

                     //  location.reload();

                  //window.location = "print_delivery.php?Last_Insert_Id=" + $x;
                    },
                    error: function (xhr, status, error) {
                        // alert(xhr.responseText);
                        alert(error);
                        console.log(xhr.responseText);
                    }


                });
          }
        });






        //Deleting
        $(document).on('click', '#deleting', function(e){
           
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
            $("#post_transaction").prop('disabled',false); //enable the post input
                $("#search_data").prop('disabled',false); //enable the search input

        });






        //CHANGING THE PRICE
        $('.table tbody').on('keyup','.adjusting',function(){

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
                        "<td style='width:130px;'><button type='button' id='deleting' name='record' class='btn btn-danger btn-xs'>Delete</td>" +
                        "<td style='width:50px;'><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-plus Add_QTY' value='9'></button></td>" +
                        "<td style='width:50px;' class='adjusting_quantity'contenteditable>1</td>" +
                        "<td style='width:50px;'><button type='button' class='btn btn-warning btn-xs glyphicon glyphicon-minus Minus_QTY'></button></td>" +
                        "<td style='font-size:15px;width:220px;'>" + product.productname + "</td>" +
                        "<td style='width:100px;' class='adjusting' contenteditable>" + product.changed_price + "</td>" +
                        "<td style='width:100px;display:none;'>" + product.changed_price + "</td>" +//Duplicate to get subtotal at run time befor increasing qty
                        "<td style='width:100px;display: none;'>" + product.database_quantity + "</td>" +


                        "<td style='display: none'>" + product.database_id + "</td>" +
                        "<td style='width:100px;' contenteditable>" + product.price_cost + "</td>" +
                        "<td style='display: none'>" + product.tax_rate + "</td>" + //DISABLE
                        "<td style='display: none'>" + product.tax_rate + "</td>" +// DISABLE DUPLICATE TO HAVE INITIAL TAX AMOUNT TO EASE CALCULATION ON QTY INCREASE OR DECREASE
                        "<td style='display: none'>" + product.tax_rate_percentage+"</td>" +//DISABLE
                        "<td style='display: none'>" + product.lastPrice+"</td>" +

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
        // $( "#the_payment_mode" ).change(function() {
        //     var selected_item = $(this).children("option:selected").val();
        //     if (selected_item==="MULTI-PAYMENT"){
        //         //alert("okkk");
        //          //$("#amount_tendered").val("");
        //         $("#change_given").val("");
        //         $("#amount_tendered").val("");
        //         $("#amount_tendered_div").hide();
        //         $("#multipayment_div").show();
        //         $("#post_cash_or_mpesa_payment").hide();
        //         $("#post_multi_payment").show();
        //         $("#multipayment_cash_given").val("");
        //         $("#multipayment_mpesa_given").val("");
        //         $("#post_multi_payment_transaction").prop('disabled',true); //enable the search input

        //     }else{
        //         $("#multipayment_div").hide();
        //         $("#change_given").val("");
        //        $("#amount_tendered").val("");
        //         $("#amount_tendered_div").show();
        //         $("#post_cash_or_mpesa_payment").show();
        //         $("#post_multi_payment").hide();
        //     }
           

        // });








        // // INSERTING THE SALES TO DB
        // $(document).on('click', '#post_multi_payment_transaction', function() {
        //     $("#post_multi_payment_transaction").prop('disabled',true);
        //         $("#post_multi_payment_transaction").text("Posting..");
                
        //         var table_data = [];

        //         $("#salesList tbody tr").each(function (row, tr) {

        //             var sub = {

        //                 'qty': $(tr).find('td:eq(2)').text(),
        //                 'pname': $(tr).find('td:eq(4)').text(),
        //                 'price': $(tr).find('td:eq(5)').text(),
        //                 'sub_tot': $(tr).find('td:eq(6)').text(),
        //                 'db_qty': $(tr).find('td:eq(7)').text(),
        //                 'db_id': $(tr).find('td:eq(8)').text(),
        //                 'db_buying_price': $(tr).find('td:eq(9)').text(),
        //                 'total_tax': $(tr).find('td:eq(10)').text(),
        //                 'tax_rate': $(tr).find('td:eq(12)').text(),

        //             };
        //             table_data.push(sub);
        //         });
                                                            
        //         $.ajax({
        //             type: "POST",
        //             url: "processing_pos/sales_multipayment.php",
        //             dataType: "text",
        //             data: {
        //                 totals: $("#totals").val(),
        //                 payment_mode:$("#the_payment_mode").val(),
        //                 cash:$("#multipayment_cash_given").val(),
        //                 mpesa:$("#multipayment_mpesa_given").val(),
        //                 data: table_data,
        //             },
        //             success: function (data) {


        //                 $x = data;
        //                 console.log($x);

        //               // location.reload();

        //             window.location = "print_multipayment.php?Last_Insert_Id=" + $x;
        //             },
        //             error: function (xhr, status, error) {
        //                 // alert(xhr.responseText);
        //                 alert(error);
        //                 console.log(xhr.responseText);
        //             }


        //         });
          
        // });










//EVENT LISTENER FOR CASH AND MPESA
 // $(function(){

 //            $('#multipayment_cash_given,#multipayment_mpesa_given').on("keydown keyup",total);

 //            function total(){
 //                var sum=(  Number($('#multipayment_cash_given').val()) +  Number($('#multipayment_mpesa_given').val())  );
 //                if(sum < Number($('#totals').val())){
 //                   $("#post_multi_payment_transaction").prop('disabled',true);
 //                    $("#change_given").val("");
 //                    $("#amount_tendered").val("");
 //                    //$("#change_given").val("");

                    

 //                }else if($("#totals").val()==0){
 //                $("#change_given").val("");
 //                $("#post_multi_payment_transaction").prop('disabled',true);
 //            }
 //                else{
 //                   var BALANCE=(sum -  Number($('#totals').val())  );
 //                    var temp_variable_two = $("#change_given").val(BALANCE);
 //                     $("#post_multi_payment_transaction").prop('disabled',false);
 //                }


 //            }
 //        });











    });
</script>



