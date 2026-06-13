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
 
 <h3 style="text-align: center;font-family: Sans-serif;color: blue;font-weight: bold;">TOTAL PRODUCT SALE REPORT</h3>
 <br>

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
        <input type="button" class="btn btn-info" name="search" id="search" value="search">
    </div>


   
    
</div>
</form>

</div>




</div>


</body>

</html>

<!-- <script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script> -->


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

  

 



$(document).on('click', '#search', function(e){
            e.preventDefault();
             var START_DATE =$("#startDate").val();
             var STOP_DATE =$("#stopDate").val();
             console.log(START_DATE);
             console.log(STOP_DATE);
             
       
           window.open('print_outs/comprehensive.php?startDate='+START_DATE + "&stopDate=" +STOP_DATE);
          // window.open('lab_esr_update.php?selected_item='+selected_item + "&TEST_DATE=" +TEST_DATE);
      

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



     });

  </script>
  
 
 
