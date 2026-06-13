<?php

session_start();
require("../db_conn/db.php");


$PAYMENT_MPESA="MPESA";
$PAYMENT_CASH="CASH";
$PAYMENT_BANK="BANK";
$deliveries_paid_status="PAID";
$deliveries_unpaid_status="UNPAID";

// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];

 $IS_AUTHORIZED="YES";
 
 $TotalPatients="SELECT sum(total) AS total_one FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT_MPESA."' ";
   $result = mysqli_query($conn,$TotalPatients);
    $row =mysqli_fetch_assoc($result);
            $TOTAL_SALES=$row['total_one'];


             $TotalPatients_two="SELECT sum(total) AS total_two FROM sales_item  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT_CASH."' ";
   $result_two = mysqli_query($conn,$TotalPatients_two);
    $row_two =mysqli_fetch_assoc($result_two);
            $TOTAL_SALES_TWO=$row_two['total_two'];


             $TotalPatients_two_two="SELECT sum(total) AS total_two_two FROM sales_item_direct  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'  ";
   $result_two_two = mysqli_query($conn,$TotalPatients_two_two);
    $row_two_two =mysqli_fetch_assoc($result_two_two);
            $TOTAL_SALES_TWO_BANK_DIRECT=$row_two_two['total_two_two'];


             $TotalPatients_three="SELECT sum(total) AS total_three FROM sales_item_multi_payment WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'";
   $result_three = mysqli_query($conn,$TotalPatients_three);
    $row_three =mysqli_fetch_assoc($result_three);
            $TOTAL_SALES_THREE=$row_three['total_three'];



              $TotalPatients_four="SELECT sum(total) AS total_four FROM sales_item_multi_payment_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_four = mysqli_query($conn,$TotalPatients_four);
    $row_four =mysqli_fetch_assoc($result_four);
            $TOTAL_SALES_FOUR=$row_four['total_four'];


           
            $TotalPatients_five="SELECT sum(total) AS total_five FROM sales_item_direct_multi  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_five = mysqli_query($conn,$TotalPatients_five);
    $row_five =mysqli_fetch_assoc($result_five);
            $TOTAL_SALES_FIVE=$row_five['total_five'];



              $TotalPatients_six="SELECT sum(total) AS total_six FROM sales_item_multi  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_six = mysqli_query($conn,$TotalPatients_six);
    $row_six =mysqli_fetch_assoc($result_six);
            $TOTAL_SALES_SIX=$row_six['total_six'];


  

          
$FINAL_TOTAL=(float)$TOTAL_SALES + (float)$TOTAL_SALES_TWO +(float)$TOTAL_SALES_THREE + (float)$TOTAL_SALES_TWO_BANK_DIRECT + (float)$TOTAL_SALES_FOUR + (float)$TOTAL_SALES_FIVE + (float)$TOTAL_SALES_SIX ;

//$LESS_EXPENSES=$FINAL_TOTAL - $TOTAL_EXPENSES;
          
          echo (number_format($FINAL_TOTAL,2));




//closing the connection
mysqli_close($conn);

?>