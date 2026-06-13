<?php

session_start();
require("../db_conn/db.php");


$PAYMENT="CASH";

// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    



 
 $TotalPatients="SELECT sum(receipt_total) AS total FROM sales  WHERE my_date='".$custom_date."' AND payment_mode='".$PAYMENT."' ";
   $result = mysqli_query($conn,$TotalPatients);
    while ($row =mysqli_fetch_assoc($result))
        {

            $TOTAL_SALES=$row['total'];

          }



           $TotalPatients2="SELECT sum(cash) AS total3 FROM multi_payment_transactions  WHERE transaction_date='".$custom_date."' ";
   $result2 = mysqli_query($conn,$TotalPatients2);
    while ($row2 =mysqli_fetch_assoc($result2))
        {

            $TOTAL_SALES2=$row2['total3'];

          }

          $THE_FINAL=(float)$TOTAL_SALES + (float)$TOTAL_SALES2 ;
           echo (number_format($THE_FINAL,2));




//closing the connection
mysqli_close($conn);

?>