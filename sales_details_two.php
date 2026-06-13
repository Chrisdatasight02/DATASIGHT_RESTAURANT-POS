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
 
 
 
<!--    <label style="color: blue;font-weight: bolder;">Sort</label>-->
<!--<select class="form-select" aria-label="Default select example" id="Selected_option">-->
<!--    <option>Select</option>-->
<!--  <option value="Today">Today</option>-->
<!--  <option value="Yesterday">Yesterday</option>-->
<!--  <option value="last 7 days">last 7 days</option>-->
<!--  <option value="Last 30 Days">Last 30 Days</option>-->
<!--</select>-->
<div style="background-color: #d1d1e0;border-radius: 15px;">

<div class="row">
   
    
    


    <div class="col-sm-6">
        <label><b>Select</b></label><br>
        <select class="form-control" id="my_category">
            <option value="Select">Select</option>
            <option value="Today" style="display:none;">Today</option>
             <option value="Last Seven Days">Last Seven Days</option>
              <option value="Last 30 Days">Last 30 Days</option>
               <option value="Last 60 Days">Last 60 Days</option>
               <option value="Last 90 Days">Last 90 Days</option>
               <option value="Last One Year">Last One Year</option>
        </select>
        <br>
        <button class="btn btn-success" id="my_query">Query</button>
    </div>


    
</div>

 <br>
</div>



<div id="my_data">
    
</div>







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
         
// $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
// $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************

  $("#showHideTable").click(function(){
    $("#test").toggle();
  });

  $(document).on('click', '.deleteHandler', function(){
var product_id = $(this).attr("id");
var MY_QTY=$(this).parent().parent().find("td:nth-child(1)").text();
        $.confirm({
            title:'Please Confirm!',
            content:'Are you sure you want to Reverse the transaction?',
            theme:'supervan',
            buttons:
            {
                yes:function(){

                    

        $.ajax({
                url:"processing/reverse_transaction.php",
                method: "post",
                data:{product_id:product_id,MY_QTY:MY_QTY,},  
                dataType:"text",
                success:function(data){
                    location.reload();
                    console.log(data)
                    
                    // resetting();
                    // $('#save').show();
                    // $('#update').hide();
                    

                }
            });

                },
                no:function(){
                    console.log(MY_QTY);
                }
            }

        });
        
        
    });



   $( "#Selected_option" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
            console.log(selected_item);
            if (selected_item==="Today"){

                  $.ajax({
                url:"processing/today_sales_details.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    // resetting();
                    // $('#save').show();
                    // $('#update').hide();
                    

                }
            });
            }else if(selected_item==="Yesterday"){
                  $.ajax({
                url:"processing/yesterday_sales_details.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                    

                }
            });
            }else if(selected_item==="last 7 days"){
                  $.ajax({
                url:"processing/last_seven_days_sales_details.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                    

                }
            });
            }else if(selected_item==="Last 30 Days"){
                  $.ajax({
                url:"processing/last_thirty_days_sales_details.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                    

                }
            });
            }

        });



});








   // EVENT_LISTENER FOR PAYMENT MODE
        // $( "#my_category" ).change(function() {
        //     var selected_item = $(this).children("option:selected").val();
        //     if (selected_item==="Multi-Payment"){
        //         $("#due").val("");
        //         $("#due_converted").val("");
        //         $("#cash_input").hide();
        //         $("#mpesa_or_cash_payment_print_button").hide();
        //         $("#my_cash_div").show();
        //         $("#my_mpesa_div").show();
        //         $("#multi_payment_print_button").show();

        //     }else {
        //         $("#cash_input").show();
        //         $("#my_cash_div").hide();
        //         $("#my_mpesa_div").hide();
        //         $("#multi_payment_print_button").hide();
        //         $("#mpesa_or_cash_payment_print_button").show();
        //     }

        // });





$(document).on('click', '#my_query', function(){

             var selected_item =$("#my_category").val();
             console.log(selected_item);
             if (selected_item==="Today") {
        console.log(selected_item);
            window.open('print_outs/today.php');
        }else if (selected_item==="Last Seven Days") {
            window.open('print_outs/last_seven_days.php');
        }else if(selected_item==="Last 30 Days"){
            window.open('print_outs/last_thirty_days.php');
        }else if(selected_item==="Last 60 Days"){
            window.open('print_outs/last_sixty_days.php');
        }else if(selected_item==="Last 90 Days"){
             window.open('print_outs/last_ninty_days.php');
        }else if(selected_item==="Last One Year"){
            window.open('print_outs/last_one_year.php');
        }
        else if(selected_item=="Select"){
              $.alert({
              title:'Sorry !',
              content: "Please Select an option",
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|5000'
            });
        }
        else{
              $.alert({
              title:'Sorry !',
              content: "Please Select an option",
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|5000'
            });
        }

    });








      

   // EVENT_LISTENER FOR PAYMENT MODE
     // $( "#my_category" ).change(function() {
     //        var selected_item = $(this).children("option:selected").val();
     //    console.log(selected_item);
     //        window.open('print_outs/today.php?selected_item='+selected_item);
     //        // window.open('lab_esr_update.php?selected_item='+selected_item + "&TEST_DATE=" +TEST_DATE);

     //    });









// Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });

  </script>
  
 
 
