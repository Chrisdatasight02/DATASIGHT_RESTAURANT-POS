<?php
session_start();
include("db_conn/db.php");

//CHECK THE SESSION
//include("check_session_script_header/check_session.php");
//$MY_CKECKS=$_SESSION['userRole'];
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

   <form method="post">
  <div class="row" style="background-color: grey;padding-top: 10px;padding-bottom: 20px">
  <div class="col">
    <label style="color: white;font-weight: bolder;">Select Date</label>
    <input type="date" class="form-control" name="startDate" id="startDate" required="true" onkeydown="return false">
  </div>
<!--   <div class="col">
    <label style="color: white;font-weight: bolder;">Last Date</label>
    <input type="date" class="form-control" name="stopDate" id="stopDate" required="true" onkeydown="return false">
  </div> -->
  <div class="col" style="padding-top: 25px">

  <button class="btn btn-success" name="search">Search</button>
  </div>
</div>

</form>
<br>

       <div style="text-align: left;padding-left: 15px">
      <p class="fa fa-user"  style="font-size: 25px; color: white;padding-top: 5px;padding-bottom: 5px;padding-left: 7px;padding-right: 7px;border-radius: 5px;background-color: #008000"> &nbsp;Report&emsp;&emsp;&emsp; <b id="total_waiting_patients"></b>&emsp;&emsp; </p>
      <span class="fas fa-circle-notch fa-spin"></span>
      </div>





<?php
        if(isset($_POST['search'])){
        $txtStartDate=$_POST['startDate'];
      //  $txtStopDate=$_POST['stopDate'];


        //getting the shift
        $get_last_id="SELECT id FROM shifts_tracking WHERE shift_date='".$txtStartDate."' ";
         $the_shift_last_id=mysqli_query($conn,$get_last_id);
        $fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
        $my_shift_id=$fetched_shift_id['id'];
         

       
        
        // Build the list from a query result-set array
        $list = "";
        $list2 = "";
         $list3 = "";
           $list4 = "";
           $list5 = "";
            $list6 = "";
             $list7 = "";
         $My_ST="PAID";
        $num = 0;
        // $sql = "SELECT product_name, count(product_name) AS amount FROM sales_item GROUP BY product_name ORDER BY product_name DESC  LIMIT 12";
        $sql="SELECT product_name, COUNT(*) as amount,sum(total) as total,sum(qty) as qty,product_primary_key FROM sales_item WHERE my_date='$txtStartDate' AND bill_status='$My_ST' GROUP BY product_name ORDER BY qty DESC ";
        $query = mysqli_query($conn, $sql) or die( mysqli_error($conn) );

        while($row = mysqli_fetch_array($query, MYSQLI_ASSOC)){
            $THE_PRODUCT_PRIMARY_KEY = $row["product_primary_key"];

         $getting_opening_stock="SELECT * FROM opening_stock WHERE shift_id='".$my_shift_id."' AND product_primary_key='".$THE_PRODUCT_PRIMARY_KEY."'   ";
           $the_single_product=mysqli_query($conn,$getting_opening_stock);
        $fetched_single_product=mysqli_fetch_array($the_single_product);

        //CHECKING RECEIVED ITEMS
         $getting_the_received_stock="SELECT SUM(qty) AS received_qty FROM sales_item_receive WHERE my_date='".$txtStartDate."' AND product_primary_key='".$THE_PRODUCT_PRIMARY_KEY."'   ";
           $the_total_received=mysqli_query($conn,$getting_the_received_stock);
        $fetched_total_received=mysqli_fetch_array($the_total_received);
       


            $num++;
            $product = $row["product_name"];
            $amount = $row["amount"];
            $total=$row["total"];
            $qty=$row["qty"];
            $my_single_product_quantity=$fetched_single_product['quantity'];
          
             $total_received=$fetched_total_received['received_qty'];
               $remaining_stock=($my_single_product_quantity - $qty)+$total_received;
               $gross_stock_total=$my_single_product_quantity + $total_received;
           
             $list .= $num.') '.$product.' </b> <br><br>';
             $list2 .= number_format($qty).' </b> <br><br>';
             $list3 .= number_format($total).' </b> <br><br>';
              $list4 .= number_format($my_single_product_quantity).' </b> <br><br>';
               $list5 .= number_format($remaining_stock).' </b> <br><br>';
                 $list6 .= number_format($total_received).' </b> <br><br>';
                  $list7 .= number_format($gross_stock_total).' </b> <br><br>';

           
        }
       
        echo "<table class='table'>";
        echo "<tr>";
        echo "<td><b>Product Name</b></td>";
        echo "<td><b>Opening Stock</b></td>";
        echo "<td><b>Received</b></td>";
        echo "<td><b>Total</b></td>";
        echo "<td><b>Quantity Sold</b></td>";
        
         echo "<td><b>Balance</b></td>";
        echo "<td><b>Total Sale</b></td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>".$list."</td>";
        echo "<td>".$list4."</td>";
         echo "<td>".$list6."</td>";
         echo "<td>".$list7."</td>";
         echo "<td>".$list2."</td>";
        
          echo "<td>".$list5."</td>";

        echo "<td>".$list3."</td>";
        echo "</tr>";
        echo "</table>";
        // mysqli_close($conn);


        $the_totalss="SELECT SUM(total) AS tot FROM sales_item WHERE my_date='".$txtStartDate."' ";
$query22 = mysqli_query($conn, $the_totalss) or die( mysqli_error($conn) );
$dispay=mysqli_fetch_array($query22);



        $the_totalss3="SELECT SUM(total) AS tot3 FROM sales_item_multi_payment WHERE my_date='".$txtStartDate."' ";
$query223 = mysqli_query($conn, $the_totalss3) or die( mysqli_error($conn) );
$dispay3=mysqli_fetch_array($query223);

$x=(float)$dispay['tot']; 
$y=(float)$dispay3['tot3']; 
$z=$x + $y;


$a="<h2 align='right' style='color:blue;font-weight:bold;'>TOTAL :  ".number_format($z)."</h2>";

echo $a;
echo "<br><br>";

  mysqli_close($conn);
}




        ?>


      <!-- CALCULATING THE NUMBER OF PATIENTS  --> 
      </div>


<?php 
//closing the connection
//mysqli_close($conn);
?>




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

//load_data();
//load_data_header();

   //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
 // $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 //  $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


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









// //****************************************************************************************
// //********************SHOW PATIENTS MORE DETAILS MODAL START************************************
// //****************************************************************************************
// $(document).on('click', '.Patient_More_Details', function(){
//  var patient_id = $(this).attr("id");
// //console.log(patient_id);
//   $.ajax({
//       url:"processing_load_lab_requests/edit_patient.php",
//       method: "post",
//       data: {patient_id:patient_id},
//       dataType: "json",
//       success:function(data){
//         if (data==0) {
//                 $.alert({
//               title:'Message !',
//               content: "Connection Timeout,Please Try again",
//               type:'red',
//               boxWidth:'400px',
//               theme:'light',
//               useBootstrap:false,
//               autoClose:'ok|5000'
//             });

//         }else{
//         // POPULATION THE FORM WITH DATA
//         $("#patientName_More_Details").val(data.name).css('font-weight', 'bold');
//         $("#phoneNumber_More_Details").val(data.phone_number).css('font-weight', 'bold');
//         $("#idNumber_More_Details").val(data.id_number).css('font-weight', 'bold');
//         $("#dateOfBirth_More_Details").val(data.date_of_birth).css('font-weight', 'bold');
//         $("#location_More_Details").val(data.location).css('font-weight', 'bold');
//         $("#insurance_More_Details").val(data.insurance).css('font-weight', 'bold');
//         $("#insuranceNumber_More_Details").val(data.insurance_no).css('font-weight', 'bold');
//         $("#gender_More_Details").val(data.gender).css('font-weight', 'bold');
//         $("#county_More_Details").val(data.county).css('font-weight', 'bold');
//         $("#Patient_number_More_Details").val(data.id).css('font-weight', 'bold');

//         // Disable click outside of bootstrap modal area to close modal
//   $('#patient_modal_More_Details').modal({backdrop: 'static', keyboard: false})
//   // open the modal
//     $('#patient_modal_More_Details').modal('show');
//       }
// }
//     });

  
      
//   });
// //****************************************************************************************
// //*******************SHOW PATIENTS MORE DETAILS MODAL END**************************************
// //*****************************************************************************************








// $(document).on('click', '.more_details', function(){
//  var the_id = $(this).attr("id"); //the id
// console.log(the_id);
//   $.ajax({
//          url:"processing_pos/load_doses.php",
//                method: "post",
//                 data:{
//                 the_id:the_id,
//                 },  
//                 dataType:"html",
//                  success:function(data){
//                        // console.log(data);
//                         $("#posted_doses").html("");
//                         $("#posted_doses").html(data);
//                  }
//      });
//   //SECOND AJAX REQUEST
//    $.ajax({
//          url:"processing_pos/load_doses_total.php",
//                method: "post",
//                 data:{
//                 the_id:the_id,
//                 },  
//                 dataType:"html",
//                  success:function(data_two){
//                         console.log("The total is"+data_two);
//                        $("#total").html("Total Bill: "+data_two).css({ "backgroundColor": "black", "color": "white","font-size":"18px","font-weight":"bolder" });
//                  }
//      });

//   // open the modal
//    $('#bill_modal').modal('show');
   
  
//   });








 // $(document).on('click', '#search_btn', function(e) {
 //  e.preventDefault();
 // var START_DATE=$("#startDate").val();
 // var STOP_DATE=$("#stopDate").val();

 //  $.ajax({
 //         url:"pharmacy_report/load_report_by_date.php",
 //               method: "post",
 //                data:{
 //                START_DATE:START_DATE,
 //                STOP_DATE:STOP_DATE,
 //                },  
 //                dataType:"html",
 //                 success:function(data_two){
 //                  $("#all_bills").html(data_two);
                       
 //                 }
 //     });
 //  //SECOND AJAX REQUEST

 //  $.ajax({
 //         url:"pharmacy_report/load_total_sales_header.php",
 //               method: "post",
 //                data:{
 //                START_DATE:START_DATE,
 //                STOP_DATE:STOP_DATE,
 //                },  
 //                dataType:"text",
 //                 success:function(data){
 //                  $("#total_waiting_patients").html(data);
                       
 //                 }
 //     });

 // });






// // TEST DROP DOWN MENU EVENT LISTENER
//       $( "#tests_name" ).change(function() {
//             var selected_item = $(this).children("option:selected").val();
//               //console.log(selected_item);
//                 $.ajax({
              
              
//                 url:"processing_load_lab_requests/fetch_test_type.php",
//                 method: "post",
//                 data: {selected_item:selected_item},
//                 dataType: "text",
//                 success:function(data){
//                   var x=data;
//                  // console.log(data);
//                   $(".link").attr('href',x); //setting the href to the appropriate link at run time
//                 },
//                 error: function (xhr, status, error) {
//                     // alert(xhr.responseText);
//                     alert(error);
//                     console.log(xhr.responseText);
//                 }
//             });
//         });




// function load_data(){
//    $.ajax({
//                 url:"processing_pos/report.php",
//                 method: "post",
//                // data:{product_id:product_id,MY_QTY:MY_QTY,},  
//                 dataType:"html",
//                 success:function(data){
//                   $("#all_bills").html("");
//                     $("#all_bills").html(data);
//                     //INITIALIZE THE DATATABLE
//            // datatablesInitialisation();
                    
                   
                    

//                 }
//             });


// }


// function load_data_header(){
//    $.ajax({
//                 url:"processing_pos/load_transactions_header.php",
//                 method: "post",
//                // data:{product_id:product_id,MY_QTY:MY_QTY,},  
//                 dataType:"text",
//                 success:function(data){
//                   $("#total_waiting_patients").html("");
//                     $("#total_waiting_patients").html(data);
//                     //INITIALIZE THE DATATABLE
//            // datatablesInitialisation();
                    
                   
                    

//                 }
//             });


// }





//RUN THE FUNCTIONS AFTER EVERY 10 SECONDS
 // setInterval(function(){
 // // $('#mytable3').DataTable().clear().destroy();
 //          load_data();
 //          load_data_header();
 //          console.log("Checking");
 //        }, 10000);  //10000 means 10 seconds






// CANCEL BILL REASOM PROMPT START

// $(document).on('click', '.cancel_bill', function(){
//   $("#reason_for_cancelling").val("");
//  var the_id = $(this).attr("id"); //the id

// $("#tracking_id").val(the_id);
// $('#cancel_reason_modal').modal({backdrop: 'static', keyboard: false})
// $("#cancel_reason_modal").modal("show");


// });








//CANCEL BILL ACTION
// $(document).on('click', '#cancel_bill_save', function(){
//   var the_id = $("#tracking_id").val(); //the id
//     var the_reason=$("#reason_for_cancelling").val();
//     if (the_reason.trim()=="") {

//                       $.alert({
//               title:'Message !',
//               content: "Sorry, Reason cannot be empty",
//               type:'red',
//               boxWidth:'400px',
//               theme:'Material',
//               useBootstrap:false,
//               autoClose:'ok|5000'
//             });
//     }else{
//      // console.log(the_id);
//  $.confirm({
//       title:'Please Confirm!',
//       content:'Are you sure you want to Cancel The Bill?',
//       theme:'Material',
//       buttons:
//       {
//         yes:function(){

//       $.ajax({
//                 url:"processing_clear_lab_fee/cancel_bill.php",
//                 method: "post",
//                data:{
//                 the_id:the_id,
//                 the_reason:the_reason,
//                },  
//                 dataType:"text",
//                 success:function(data){
//                   if (data==1) {
//                     $("#tracking_id").val("");
//                     $("#cancel_reason_modal").modal("hide");
//                     load_data();
//           load_data_header();

//                       $.alert({
//               title:'Success !',
//               content: "Bill Cancelled Successfully",
//               type:'green',
//               boxWidth:'400px',
//               theme:'Material',
//               useBootstrap:false,
//               autoClose:'ok|5000'
//             });

//                   }else{
//                     $("#tracking_id").val("");
//                     $("#cancel_reason_modal").modal("hide");
// console.log(data);
//                         $.alert({

//               title:'Message !',
//               content: "Connection Timeout,Please Try again",
//               type:'red',
//               boxWidth:'400px',
//               theme:'Material',
//               useBootstrap:false,
//               autoClose:'ok|5000'
//             });

//                   }
                  
                    

//                 }
//             });

//         },
//         no:function(){
//            $("#tracking_id").val("");
//           $("#cancel_reason_modal").modal("hide");

//         }
//       }

//     });
//     }
//   });
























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


//*****************************************************************************************************
//********************lab modal close BTN event START*************************************************
//*****************************************************************************************************
$("#lab_close_btn").click(function(){
            $("#lab_modal").modal('hide');//hide the modal on X btn click
            $('#lab_tests_form').trigger("reset");//resetting the form when X btn is clicked
           
           
        });
//*****************************************************************************************************
//*******************lab modal close BTN event END*************************************************
//*****************************************************************************************************


//*****************************************************************************************************
//********************lab modal close BTN event START*************************************************
//*****************************************************************************************************
$("#lab_close").click(function(){
            $("#lab_modal").modal('hide');//hide the modal on X btn click
            $('#lab_tests_form').trigger("reset");//resetting the form when X btn is clicked
           
           
        });
//*****************************************************************************************************
//*******************lab modal close BTN event END*************************************************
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