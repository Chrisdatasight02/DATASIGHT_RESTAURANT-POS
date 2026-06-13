<?php
session_start();
include("db_conn/db.php");

$MY_PAYMENT_STATUS="UNPAID";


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
<style type="text/css">
    .loader{
        display: none;
      }
  </style>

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

 <div class="container">  

     <div style="background-color: white;">
     
     <p style="font-weight: bolder;color: blue" class="fas fa-user-lock"> Welcome : <?php echo $_SESSION["userName"];?></p>
   <!-- CALCULATING THE NUMBER OF PATIENTS  --> 




   <div style="background-color: #d1d1e0;border-radius: 15px;">
<form method="post">
<div class="row">
    <div class="col-sm-3">
        <label><b>Start Date</b></label>
        <input type="date" name="startDate" id="startDate" class="form-control" style="width: 200px">&nbsp;&nbsp;&nbsp;
    </div>
    <div class="col-sm-3">
        <label><b>Stop Date</b></label>
        <input type="date" name="stopDate" id="stopDate" class="form-control" style="width: 200px">
    </div>
   
    <div class="col-sm-3">
        <label><b>Search</b></label><br>
        <input type="submit" class="btn btn-info" name="search" id="search" value="search">
    </div>


    
</div>
</form>

</div>
<br>





    <div class="row" style="text-align: center;">
    				
                    <div class="col-sm-4" style="background-color: #00cc7a">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Cash Transactions&nbsp;Ksh&nbsp;<b id="cash_transactions"></b></i>
                      </div>
                      
                               
                    </div>

                     <div class="col-sm-4" style="background-color: #40bf40">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">MPESA Transactions&nbsp;Ksh&nbsp;<b id="mpesa_transactions"></b></i>
                      </div>
                    </div>

                     <div class="col-sm-4" style="background-color: #c68c53">
                      <div style="font-size: 20px">
                       <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Loses&nbsp;Ksh&nbsp;<b id="loses"></b></i>
                      </div>
                    </div>
                  

    </div>

    <br>
    <div class="row" style="text-align: center;">

                    
                    
                    


                     <div class="col-sm-4" style="background-color:#660066">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Bank&nbsp;Ksh&nbsp;<b id="total_bank"></b></i>
                      </div>
                    </div>

                     <div class="col-sm-4" style="background-color:#cc7a00">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Paid Deliveries&nbsp;Ksh&nbsp;<b id="sales_paid_deliveries"></b></i>
                      </div>
                    </div>

                    <div class="col-sm-4" style="background-color:#800000">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Lipa Mdogo Payments&nbsp;Ksh&nbsp;<b id="sales_unpaid_deliveries"></b></i>
                      </div>
                    </div>

                     

    </div>	

<br>
    <div class="row" style="text-align: center;">

         

                      <div class="col-sm-4" style="background-color:#4d2600">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Expenses&nbsp;Ksh&nbsp;<b id="my_total_expenses"></b></i>
                      </div>
                    </div>


         <div class="col-sm-4" style="background-color:red">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Total Sales&nbsp;Ksh&nbsp;<b id="my_total_sales"></b></i>
                      </div>
         </div>

          <div class="col-sm-4" style="background-color:#000000">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Total Cost Price&nbsp;Ksh&nbsp;<b id="my_total_cost_price"></b></i>
                      </div>
         </div>

        

        

    </div>  

<br>
    <div class="row" style="text-align: center;">

           <div class="col-sm-4" style="background-color:#664400">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Gross Profit Margin&nbsp;Ksh&nbsp;<b id="my_gross_profit_margin"></b></i>
                      </div>
         </div>



           <div class="col-sm-4" style="background-color:#992600">
                      <div style="font-size: 20px">
                        <i class="fas fa-book-open" style="color: white;font-size: 35px;padding-top: 5px;"></i><br>
                        <i style="color: white;font-weight: bolder;">Net Profit Margin&nbsp;Ksh&nbsp;<b id="my_net_profit_margin"></b></i>
                      </div>
         </div>

         <div class="col-sm-4">
                      <div style="font-size: 25px">
                        <button class="btn btn-secondary btn-lg" id="printing_summary_report">Print</button>
                      </div>
         </div>

    </div>


<div class="row" style="text-align: center;">
<br>
<p><b>Deliveries Not included in</b></p>

<ol>
  
  <li>Total Sales</li>

</ol>

</div>  
     



         




      </div>
</div>

</body>

</html>


<script src="data-tables-buttons/one.js"></script>
<script src="data-tables-buttons/two.js"></script>
<script src="data-tables-buttons/three.js"></script>
<script src="data-tables-buttons/four.js"></script>
<script src="data-tables-buttons/five.js"></script>
<script src="data-tables-buttons/six.js"></script>
<script src="data-tables-buttons/seven.js"></script>




 
  <script>

$(document).ready(function(){


   $(document).on('click', '#search', function(e){
      e.preventDefault();
        var START_DATE = $("#startDate").val();
        var STOP_DATE = $("#stopDate").val();

        console.log(START_DATE);
        console.log(STOP_DATE);

        load_sales_cash();
load_sales_mpesa();

//load_sales_multi_payment();
//load_sales_back_dates();
load_sales_lipa_mdogo();
load_sales_paid_delivery();
load_today_all_sales();
load_today_expenses();
load_sales_bank();
load_sales_loses();
load_net_profit_margin();
load_gross_profit_margin();
load_today_total_cost_price();
//load_today_all_sales2();


function load_sales_cash(){
   $.ajax({
                url:"reports_two/load_today_cash_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#cash_transactions").html("0");
                //   }else{
                  $("#cash_transactions").html("");
                    $("#cash_transactions").html(data);
             
                    
                 //  }
                    

                }
            });


}



function load_net_profit_margin(){
   $.ajax({
                url:"reports_two/calculate_net_profit_margin.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#my_net_profit_margin").html("0");
                //   }else{
                  $("#my_net_profit_margin").html("");
                    $("#my_net_profit_margin").html(data);
             
                    
                 //  }
                    

                }
            });


}


function load_gross_profit_margin(){
   $.ajax({
                url:"reports_two/calculate_gross_profit_margin.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#my_gross_profit_margin").html("0");
                //   }else{
                  $("#my_gross_profit_margin").html("");
                    $("#my_gross_profit_margin").html(data);
             
                    
                 //  }
                    

                }
            });


}


function load_sales_mpesa(){
   $.ajax({
                url:"reports_two/load_today_mpesa_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#mpesa_transactions").html("0");
                //   }else{
                  $("#mpesa_transactions").html("");
                    $("#mpesa_transactions").html(data);
             
                    
                  // }
                    

                }
            });


}



function load_sales_bank(){
   $.ajax({
                url:"reports_two/load_today_bank_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#mpesa_transactions").html("0");
                //   }else{
                  $("#total_bank").html("");
                    $("#total_bank").html(data);
             
                    
                  // }
                    

                }
            });


}






function load_sales_multi_payment(){
   $.ajax({
                url:"reports_two/load_today_multipayment_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#multi_payments_transactions").html("0");
                //   }else{
                  $("#multi_payments_transactions").html("");
                    $("#multi_payments_transactions").html(data);
             
                    
                  // }
                    

                }
            });


}





function load_sales_loses(){
   $.ajax({
                url:"reports_two/load_today_loses.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#multi_payments_transactions").html("0");
                //   }else{
                  $("#loses").html("");
                    $("#loses").html(data);
             
                    
                  // }
                    

                }
            });


}









function load_sales_lipa_mdogo(){
   $.ajax({
                url:"reports_two/load_today_lipa_mdogo.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#sales_unpaid_deliveries").html("0");
                //   }else{
                  $("#sales_unpaid_deliveries").html("");
                    $("#sales_unpaid_deliveries").html(data);
             
                    
                  // }
                    

                }
            });


}




function load_sales_paid_delivery(){
   $.ajax({
                url:"reports_two/load_today_paid_delivery_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#sales_paid_deliveries").html("0");
                //   }else{
                  $("#sales_paid_deliveries").html("");
                    $("#sales_paid_deliveries").html(data);
             
                    
                 //  }
                    

                }
            });


}


function load_today_all_sales(){
   $.ajax({
                url:"reports_two/load_today_all_transactions.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#my_total_sales").html("0");
                //   }else{
                  $("#my_total_sales").html("");
                    $("#my_total_sales").html(data);
             
                    
                  // }
                    

                }
            });


}





// function load_today_all_sales2(){

// var MY_CASH=$("#cash_transactions").html();
// var MY_MPESA=$("#mpesa_transactions").html();
// var MY_BANK=$("#total_bank").html();
// alert(MY_CASH);
// //var GRAND_TOTAL=MY_CASH + MY_MPESA + MY_BANK;

//  //$("#my_total_sales").html("");
//     $("#my_total_sales").html(MY_CASH);

 


// }






function load_today_expenses(){
   $.ajax({
                url:"reports_two/load_today_expenses.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#my_total_expenses").html("0");
                //   }else{
                  $("#my_total_expenses").html("");
                    $("#my_total_expenses").html(data);
             
                    
                 //  }
                    

                }
            });


}



function load_today_total_cost_price(){
   $.ajax({
                url:"reports_two/calculate_total_cost_price.php",
                method: "post",
                 data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
                dataType:"text",
                success:function(data){
                  console.log(data);
                //   if (data=="") {
                //       $("#my_total_cost_price").html("0");
                //   }else{
                  $("#my_total_cost_price").html("");
                    $("#my_total_cost_price").html(data);
             
                    
                  // }
                    

                }
            });


}

    });



// load_registration_cash();
// load_registration_mpesa();
// load_registration_bank();
// load_registration_invoice();
// load_registration_unpaid();
//  load_lab_cash();
//  load_lab_mpesa();
//  load_lab_bank();
//  load_lab_unpaid();
//  load_lab_invoice();
//  load_radiology_cash();
//  load_radiology_mpesa();
//  load_radiology_bank();
// load_radiology_unpaid();
// load_radiology_invoices();
   //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
 // $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 //$.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************







  //****************************************************************************************
//********************DATATABLES INITIALIZATION START***************************************
//*****************************************************************************************
//   function datatablesInitialisation(){
//        $("#mytable3").DataTable({
//         dom: 'lBfrtip',
//         buttons: [
//             {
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
// }
  
//****************************************************************************************
//********************DATATABLES INITIALIZATION END***************************************
//*****************************************************************************************











$(document).on('click', '#printing_summary_report', function(e){
e.preventDefault();
var CASH_TRANSACTIONS=$("#cash_transactions").html();
var MPESA_TRANSACTIONS=$("#mpesa_transactions").html();
var MULTI_PAYMENTS_TRANSACTIONS=$("#multi_payments_transactions").html();
//console.log("multi is"+MULTI_PAYMENTS_TRANSACTIONS);
var SALES_UNPAID_DELIVERIES=$("#sales_unpaid_deliveries").html();
var SALES_PAID_DELIVERIES=$("#sales_paid_deliveries").html();
var MY_TOTAL_SALES=$("#my_total_sales").html();
var MY_TOTAL_EXPENSES=$("#my_total_expenses").html();  
var TOTAL_BANK=$("#total_bank").html();
//var MY_PROFIT_MARGIN=$("#my_profit_margin").html();
var MY_GROSS_PROFIT_MARGIN=$("#my_gross_profit_margin").html();
var MY_NET_PROFIT_MARGIN=$("#my_net_profit_margin").html();
var MY_TOTAL_COST_PRICE=$("#my_total_cost_price").html();



  window.open('print_summary.php?CASH_TRANSACTIONS='+CASH_TRANSACTIONS + '&MPESA_TRANSACTIONS=' + MPESA_TRANSACTIONS + '&MULTI_PAYMENTS_TRANSACTIONS=' + MULTI_PAYMENTS_TRANSACTIONS + '&SALES_UNPAID_DELIVERIES=' + SALES_UNPAID_DELIVERIES + '&SALES_PAID_DELIVERIES=' + SALES_PAID_DELIVERIES+ '&MY_TOTAL_SALES=' + MY_TOTAL_SALES + '&MY_TOTAL_EXPENSES=' + MY_TOTAL_EXPENSES + '&TOTAL_BANK=' + TOTAL_BANK + '&MY_GROSS_PROFIT_MARGIN=' + MY_GROSS_PROFIT_MARGIN + '&MY_NET_PROFIT_MARGIN=' + MY_NET_PROFIT_MARGIN + '&MY_TOTAL_COST_PRICE=' + MY_TOTAL_COST_PRICE); //SENDING ONE VARIABLE
  
   });






//RUN THE FUNCTIONS AFTER EVERY 10 SECONDS
 setInterval(function(){
    // load_registration_cash();
    // load_registration_mpesa();
    // load_registration_bank();
    // load_registration_invoice();
          console.log("Checking");
        }, 10000);  //10000 means 10 seconds




















//****************************************************************************************
//******************** patient more details close x event START*************************************************
//*****************************************************************************************
$("#close_more_details_modal").click(function(){
            $("#patient_modal_More_Details").modal('hide');//hide the modal on X btn click
            $('#patient_more_details_form').trigger("reset");//resetting the form when X btn is clicked
           
        });
//****************************************************************************************
//********************patient more details close x event END*************************************************
//*****************************************************************************************


//****************************************************************************************
//******************** cancel reason close x event START*************************************************
//*****************************************************************************************
$("#cancel_close").click(function(){
            $("#cancel_reason_modal").modal('hide');//hide the modal on X btn click
            $('#reason_for_cancelling').val("");//resetting the form when X btn is clicked
           
        });
//****************************************************************************************
//********************cancel reason close x event END*************************************************
//*****************************************************************************************

//****************************************************************************************
//******************** cancel reason close btn event START*************************************************
//*****************************************************************************************
$("#cancel_close_btn").click(function(){
            $("#cancel_reason_modal").modal('hide');//hide the modal on X btn click
            $('#reason_for_cancelling').val("");//resetting the form when X btn is clicked
           
        });
//****************************************************************************************
//********************cancel reason close btn event END*************************************************
//*****************************************************************************************


//****************************************************************************************
//******************** patient payment close x event START*************************************************
//*****************************************************************************************
$("#close_payments_modal").click(function(){
            $("#patient_payment").modal('hide');//hide the modal on X btn click
            $('#patient_payments_form').trigger("reset");//resetting the form when X btn is clicked
            $("#mpesa_transaction_div").hide();
           
        });
//****************************************************************************************
//********************patient payment close x event END*************************************************
//*****************************************************************************************




//*****************************************************************************************************
//********************patient more details close BTN event START*************************************************
//*****************************************************************************************************
$("#close_btn_more_details_modal").click(function(){
            $("#patient_modal_More_Details").modal('hide');//hide the modal on X btn click
            $('#patient_more_details_form').trigger("reset");//resetting the form when X btn is clicked
           
        });
//*****************************************************************************************************
//********************patient more details close BTN event END*************************************************
//*****************************************************************************************************




//*****************************************************************************************************
//********************patient Payment close BTN event START*************************************************
//*****************************************************************************************************
$("#close_btn_payments_modal").click(function(){
            $("#patient_payment").modal('hide');//hide the modal on X btn click
            $('#patient_payments_form').trigger("reset");//resetting the form when X btn is clicked
            $("#mpesa_transaction_div").hide();
           
        });
//*****************************************************************************************************
//********************patient Payment close BTN event END*************************************************
//*****************************************************************************************************






 //***************************************************************************************************
 // **************MENU TOGGLE SCRIPT START************************************************************
 //***************************************************************************************************
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });
//***************************************************************************************************
// **************MENU TOGGLE SCRIPT END*************************************************************
//***************************************************************************************************

    });
  </script>