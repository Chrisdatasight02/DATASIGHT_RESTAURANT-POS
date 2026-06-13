<?php
session_start();
include("db_conn/db.php");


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
<div style="font-weight: bolder;color: blue;text-align: center;font-size: 30px">Report By Username</div>
<form method="post">
  <div class="row" style="background-color: grey;padding-top: 10px;padding-bottom: 20px">
  <div class="col">
    <label style="color: white;font-weight: bolder;">Start Date</label>
    <input type="date" class="form-control" name="startDate" id="startDate" required="true" onkeydown="return false">
  </div>
  <div class="col">
    <label style="color: white;font-weight: bolder;">Last Date</label>
    <input type="date" class="form-control" name="stopDate" id="stopDate" required="true" onkeydown="return false">
  </div>
  <div class="col" style="padding-top: 25px">

  <input type="submit" class="btn btn-dark" name="search_btn" id="search_btn" value="search">
  </div>
</div>

</form>

  
      </div>





</body>

</html>



 
  <script>

$(document).ready(function(){


$("#patients_computation").hide();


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
   
// function datatablesInitialisation(){
//        $("#patients_table_by_date_ranges").DataTable({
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





$(document).on('click', '#search_btn', function(e){
e.preventDefault();
var START_DATE=$("#startDate").val();
var STOP_DATE=$("#stopDate").val();
if (START_DATE=="" || STOP_DATE=="") {
    $.alert({
              title:'Message !',
              content: "Please Select Both Date Ranges",
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|5000'
            });
}else{

  console.log(START_DATE);
  console.log(STOP_DATE);
  window.open('print_outs/report_by_user_name.php?START_DATE='+START_DATE + '&STOP_DATE=' + STOP_DATE); //SENDING ONE VARIABLE
   // window.open('print_outs/test - Copy.php?START_DATE='+START_DATE); //SENDING ONE VARIABLE

}

   });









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