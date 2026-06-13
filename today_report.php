<?php
session_start();
include("db_conn/db.php");

//CHECK THE SESSION
//include("check_session_script_header/check_session.php");
$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];

// if ( (!isset($_SESSION['userNameId'])) && (!isset($_SESSION['userName'])) && (!isset($_SESSION['userRole'])) || $MY_CKECKS != $MY_ROLE) {
//   header("Location: login/index.php");
// }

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

       <div style="text-align: left;padding-left: 15px">
      <p class="fa fa-user"  style="font-size: 25px; color: white;padding-top: 5px;padding-bottom: 5px;padding-left: 7px;padding-right: 7px;border-radius: 5px;background-color: #007bff">Today Total Transactions: <b id="total_waiting_patients"></b>&emsp;&emsp; </p>
      <span class="fas fa-circle-notch fa-spin"></span>
      </div>



      <!-- CALCULATING THE NUMBER OF PATIENTS  --> 
      </div>




<div class="col-sm-12">
       <table class="table table-hover" id="mytable3">
                          <thead>  
                               <tr style="background-color: #007bff;color: white">  
                                   
                                     <th >RECEIPT NO</th>
                                      <th >TOTAL</th>
                                    <th>PAYMENT MODE</th>
                                   
                                    <th >Posted by</th> 
                                   
                                   <th >Action</th>
                                 
                               </tr>

                            </thead>
                               <tbody id="all_bills">   
                                
                               
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
                          </div>
      
    </div>









<div class="modal" tabindex="-1" role="dialog" id="transactions">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#007bff;color: white;font-weight: bolder;;">
        <h5 class="modal-title">Products</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        
          <table class="table table-hover">
                          <thead>  
                               <tr style="font-size: 12p;color: blue;">  
                                   
                                     <th >PRODUCT</th>
                                     <th>PRICE</th>
                                   
                                    <th >QTY</th> 
                                    <th >TOTAL</th>
                                   <!-- <th >Action</th> -->
                                 
                               </tr>
                            </thead>
                               <tbody id="all_transactions">   
                               </tbody> 
            </table>
            <div id="total"></div>
          
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>












<?php 
//closing the connection
mysqli_close($conn);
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

load_data();
load_data_header();


    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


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
$(document).on('click', '.more_details', function(){
 var id = $(this).attr("id");
//console.log(patient_id);
  $.ajax({
      url:"processing_pos/fetch_sales.php",
      method: "post",
      data: {id:id},
      dataType: "html",
      success:function(data){
       console.log(data);
     $('#all_transactions').html(""); 
    $('#all_transactions').html(data);
        // Disable click outside of bootstrap modal area to close modal
  $('#patient_modal_More_Details').modal({backdrop: 'static', keyboard: false})
  // open the modal
    $('#transactions').modal('show');
    
}
    });

  
      
  });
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








//  $(document).on('click', '#lab_save', function(e) {
//  //$patientName=$("#patientName").html();
//  patientNumber=$("#patientNumber").html();
//  myPrimaryKey=$("#my_primary_key").html();
//   testSentBy=$("#lab_test_sent_by").html();
// var LINK=$(".link").attr("href");
// console.log(LINK);
// window.location=LINK+"?patientNumber=" + patientNumber + "&myPrimaryKey=" +myPrimaryKey + "&sentBy=" +testSentBy ;



//  });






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




function load_data(){
   $.ajax({
                url:"processing_pos/load_report.php",
                method: "post",
               // data:{product_id:product_id,MY_QTY:MY_QTY,},  
                dataType:"html",
                success:function(data){
                  $("#all_bills").html("");
                    $("#all_bills").html(data);
                    //INITIALIZE THE DATATABLE
           // datatablesInitialisation();
                    
                   
                    

                }
            });


}


function load_data_header(){
   $.ajax({
                url:"processing_pos/load_transactions_header.php",
                method: "post",
               // data:{product_id:product_id,MY_QTY:MY_QTY,},  
                dataType:"text",
                success:function(data){
                  $("#total_waiting_patients").html("");
                    $("#total_waiting_patients").html(data);
                    //INITIALIZE THE DATATABLE
           // datatablesInitialisation();
                    
                   
                    

                }
            });


}





//RUN THE FUNCTIONS AFTER EVERY 10 SECONDS
 setInterval(function(){
 // $('#mytable3').DataTable().clear().destroy();
          load_data();
          load_data_header();
          console.log("Checking");
        }, 10000);  //10000 means 10 seconds






// CANCEL BILL REASOM PROMPT START

$(document).on('click', '.cancel_bill', function(){
  $("#reason_for_cancelling").val("");
 var the_id = $(this).attr("id"); //the id

$("#tracking_id").val(the_id);
$('#cancel_reason_modal').modal({backdrop: 'static', keyboard: false})
$("#cancel_reason_modal").modal("show");


});








//CANCEL BILL ACTION
$(document).on('click', '#cancel_bill_save', function(){
  var the_id = $("#tracking_id").val(); //the id
    var the_reason=$("#reason_for_cancelling").val();
    if (the_reason.trim()=="") {

                      $.alert({
              title:'Message !',
              content: "Sorry, Reason cannot be empty",
              type:'red',
              boxWidth:'400px',
              theme:'Material',
              useBootstrap:false,
              autoClose:'ok|5000'
            });
    }else{
     // console.log(the_id);
 $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Cancel The Bill?',
      theme:'Material',
      buttons:
      {
        yes:function(){

      $.ajax({
                url:"processing_clear_lab_fee/cancel_bill.php",
                method: "post",
               data:{
                the_id:the_id,
                the_reason:the_reason,
               },  
                dataType:"text",
                success:function(data){
                  if (data==1) {
                    $("#tracking_id").val("");
                    $("#cancel_reason_modal").modal("hide");
                    load_data();
          load_data_header();

                      $.alert({
              title:'Success !',
              content: "Bill Cancelled Successfully",
              type:'green',
              boxWidth:'400px',
              theme:'Material',
              useBootstrap:false,
              autoClose:'ok|5000'
            });

                  }else{
                    $("#tracking_id").val("");
                    $("#cancel_reason_modal").modal("hide");
console.log(data);
                        $.alert({

              title:'Message !',
              content: "Connection Timeout,Please Try again",
              type:'red',
              boxWidth:'400px',
              theme:'Material',
              useBootstrap:false,
              autoClose:'ok|5000'
            });

                  }
                  
                    

                }
            });

        },
        no:function(){
           $("#tracking_id").val("");
          $("#cancel_reason_modal").modal("hide");

        }
      }

    });
    }
  });
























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