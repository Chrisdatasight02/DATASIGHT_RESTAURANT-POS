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


   <!--  <div class="col-sm-3">
        <label><b>Select</b></label><br>
        <select class="form-control">
            <option>Today</option>
        </select>
    </div> -->
    
</div>
</form>

</div>

<br>



<?php

if(isset($_POST['search'])){
      $txtStartDate=$_POST['startDate'];
        $txtStopDate=$_POST['stopDate'];
        $SHOP=$_POST['my_shop'];
        $MY_STATUSS="PAID";
        $query_search="SELECT sum(total) AS total,sum(cost_price_total) as total_two FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND bill_status ='$MY_STATUSS'";
        $result = mysqli_query($conn,$query_search);

        while ($row = mysqli_fetch_assoc($result))
        {
            $TOTAL_SALES=$row['total'];
            ?>
<div class="container">
  <div class="row">
    <div class="col" style="background-color: #8291ee">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Total Sales</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($row['total']); ?></p>
    </div>

<?php } ?>


   <?php
          $query_search_two="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND payment_mode='Mpesa'";
        $result_two = mysqli_query($conn,$query_search_two);

        while ($row_two = mysqli_fetch_assoc($result_two))
        {
         
    ?>

    <div class="col" style="background-color: #739272">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Mpesa</p>
   <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($row_two['total']);?></p>
</div>
<?php } ?>




<?php
          $query_search_three="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND payment_mode='Cash'";
        $result_two_three = mysqli_query($conn,$query_search_three);

        while ($row_two_three = mysqli_fetch_assoc($result_two_three))
        {
           $total_cash=$row_two_three['total'];
         
    ?>

<div class="col" style="background-color: #f1a379">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Cash</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($total_cash);?></p>
</div>
<?php }?>



  

<?php
          $query_search_four="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND payment_mode='Bank'";
        $result_two_four = mysqli_query($conn,$query_search_four);

        while ($query_search_four = mysqli_fetch_assoc($result_two_four))
        {
         
    ?>

    <div class="col" style="background-color: #ef8fd9">
   <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Bank</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($query_search_four['total']);?></p>
</div>
<?php }?>
</div>





<div class="row">

<?php
          //CALCULATING TOTAL EXPENSES
        $query_search_ten="SELECT sum(amount) AS total FROM expenses WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate'";
        $result_10 = mysqli_query($conn,$query_search_ten);

        while ($row_10 = mysqli_fetch_assoc($result_10))
        {

          

        
         
    ?>

    
    <div class="col" style="background-color: #48cdc1">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Expenses</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php
    if ($row_10['total']=="") {
        $Expenses=0;
        echo number_format($Expenses);
    }else{
        $Expenses=$row_10['total'];
     echo number_format($Expenses);
 }

     ?></p>
    </div>
    <?php }?>






<?php

 $query_search_profit="SELECT sum(total) AS total,sum(cost_price_total) as total_two FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND bill_status ='$MY_STATUSS'";
        $result_profit = mysqli_query($conn,$query_search_profit);

        while ($row_profit = mysqli_fetch_assoc($result_profit))
        { 
            
            
            $profit=$row_profit['total'] - $row_profit['total_two'];
      
?>

    <div class="col" style="background-color: #cd485c">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Profit</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($profit);?></p>
    </div>
    <?php }?>



    <div class="col" style="background-color: #cda948">
   <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px"><b style="display: none;">Net Cash Box...</b></p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px;display: none;">Ksh: 
        <?php 
        $results=$total_cash - $Expenses;
        echo number_format($results);
        ?></p>
   </div>








<?php
$STSS="UNPAID";
  $query_search_delivery="SELECT sum(total) AS total FROM sales_item_delivery WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND bill_status='$STSS' ";
        $result_delivery = mysqli_query($conn,$query_search_delivery);

        while ($row_delivery = mysqli_fetch_assoc($result_delivery))
        {
            $row_delivery['total'];
           

      
?>

    <div class="col" style="background-color: #4ccd48">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Pending Deliveries</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($row_delivery['total']);?></p>
   </div>

  </div>
</div>


<?php } ?>









<?php
$STSS2="PAID";
  $query_search_delivery2="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate'  AND bill_status='$STSS2'";
        $result_delivery2 = mysqli_query($conn,$query_search_delivery2);

        while ($row_delivery2 = mysqli_fetch_assoc($result_delivery2))
        {
            $row_delivery2['total'];
           

      
?>

    <div class="col" style="background-color: #1a0000">
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px"> Paid Deliveries</p>
    <p style="font-weight: bolder;text-align: center;color: white;font-size: 18px">Ksh: <?php echo number_format($row_delivery2['total']);?></p>
   </div>
    <?php }?>










<div class="btn col-sm-12" id="showHideTable" style="font-weight: bolder;">Toggle</button>
    <i class="fas fa-cog fa-spin" style="font-size: 20px"></i>
<div id="test" style="display: none;">
<table class="table table-sm" id="#mytable">
    <thead>
    <tr class="bg-info" style="color: white">
        
        <th >Name</th>
        <th >Price</th>
        <th >Quantity</th>
        <th >Total</th>
        
       <!--  <th >Shop</th> -->
        <th >Payment</th>
        <!--<th >Served By</th> -->
        <th >Date</th>
        <th >Time</th>
        <th >Reverse</th>
        <th style="display: none;">DB qty</th>
       

    </tr>

    </thead>
    <tbody>

        <?php

         $query = "SELECT * FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND bill_status='$MY_STATUSS' ORDER BY purchase_id ASC ";
        //$query = 'SELECT * FROM sales_item where my_date BETWEEN "$txtStartDate" AND "$txtStopDate"';

        $result = mysqli_query($conn, $query);


    while($row = mysqli_fetch_array($result))
    {

        ?>
<tr>
             
            <td style="text-align: left"><?php echo $row["product_name"]; ?></td>
            <td><?php echo $row["selling_price"]; ?></td>
            <td><?php echo $row["qty"]; ?></td>
            <td><?php echo $row["total"]; ?></td>
            
           
            <td><?php echo $row["payment_mode"]; ?></td>
             <td><?php echo $row["my_date"]; ?></td>
            <td><?php echo $row["custom_time"]; ?></td>
            <td ><input type="button" name="delete" value="Reverse" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>
            <td style="display: none"><?php echo $row["product_primary_key"];?></td>
            
        </tr>
  <!--   </tbody>
</table> -->

</div>
        <?php }?>
        <?php }?>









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
         
 //$.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 //$.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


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


// Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });

  </script>
  
 
 
