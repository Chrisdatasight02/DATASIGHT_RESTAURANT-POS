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

    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script> -->

<link rel="stylesheet" href="moris/one.css">
  <script src="moris/two.js"></script>
<script src="moris/three.js"></script>
  <script src="moris/four.js"></script> 

<!-- <script src="morris.js-0.5.1/morris.js"></script> -->

  


</head>

<body>
<!-- <link rel="stylesheet" href="moris/one.css">
 
<script src="moris/three.js"></script>
  <script src="moris/four.js"></script>  -->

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
 
 <h3 style="text-align: center;font-family: Sans-serif;color: blue;font-weight: bold;">ALL SALES CHART</h3>
 <br>

 
<?php 

date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME

  $sql2 = "SELECT product_name, COUNT(*) as amount,sum(total) as total,sum(qty) as qty,selling_price as sp FROM sales_item  GROUP BY product_name ORDER BY qty DESC;  ";
             $fire2 = mysqli_query($conn,$sql2);
             $chart_data = '';
             while ($row = mysqli_fetch_array($fire2)) {

             // $CALCULATED_MARGIN=$row['my_total'] - $row['my_total_cost_price'];

                $chart_data .= "{ year:'".$row["product_name"]."', profit:".$row["total"].", purchase:".$row['qty'].", sale:".$row['sp']."}, ";
             }

             $chart_data = substr($chart_data, 0, -2);


?>



<div class="container" style="width:900px;">
     
   <br /><br />
   <div id="chart"></div>
  </div>













</div>


</body>

</html>



<script>

  $(document).ready(function(){
      
             //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
 //$.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 //$.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************

  

 


Morris.Bar({
 element : 'chart',
 data:[<?php echo $chart_data; ?>],
 xkey:'year',
 ykeys:['profit', 'purchase', 'sale'],
 labels:['Total Sales', 'Quantity Sold', 'Selling Price'],
 hideHover:'auto',
 stacked:true
});







      







// Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });



     });

  </script>
  
 
 
