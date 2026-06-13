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
                                    



 
 $TotalPatients="SELECT sum(receipt_total) AS total_one FROM sales WHERE my_date='".$custom_date."' AND payment_mode='".$PAYMENT_MPESA."' ";
   $result = mysqli_query($conn,$TotalPatients);
    $row =mysqli_fetch_assoc($result);
            $TOTAL_SALES=$row['total_one'];


             $TotalPatients_two="SELECT sum(receipt_total) AS total_two FROM sales  WHERE my_date='".$custom_date."' AND payment_mode='".$PAYMENT_CASH."' ";
   $result_two = mysqli_query($conn,$TotalPatients_two);
    $row_two =mysqli_fetch_assoc($result_two);
            $TOTAL_SALES_TWO=$row_two['total_two'];


             $TotalPatients_two_two="SELECT sum(receipt_total) AS total_two_two FROM sales_multi_payment  WHERE my_date='".$custom_date."'  ";
   $result_two_two = mysqli_query($conn,$TotalPatients_two_two);
    $row_two_two =mysqli_fetch_assoc($result_two_two);
            $TOTAL_SALES_TWO_BANK=$row_two_two['total_two_two'];


             $TotalPatients_two_two2="SELECT sum(receipt_total) AS total_two_three FROM sales_direct  WHERE my_date='".$custom_date."'  ";
   $result_two_two2 = mysqli_query($conn,$TotalPatients_two_two2);
    $row_two_two2 =mysqli_fetch_assoc($result_two_two2);
            $TOTAL_SALES_TWO_BANK2=$row_two_two2['total_two_three'];


             


  


          
$FINAL_TOTAL=(float)$TOTAL_SALES + (float)$TOTAL_SALES_TWO +(float)$TOTAL_SALES_TWO_BANK+(float)$TOTAL_SALES_TWO_BANK2 ;

//$LESS_EXPENSES=$FINAL_TOTAL - $TOTAL_EXPENSES;
          
           echo (number_format($FINAL_TOTAL,2));




//closing the connection
mysqli_close($conn);

?>