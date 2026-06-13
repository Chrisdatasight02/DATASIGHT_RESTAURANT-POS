<?php

session_start();
require("../db_conn/db.php");


$PAYMENT="BANK";

// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];

$IS_AUTHORIZED="YES";


 
 $TotalPatients="SELECT sum(other_payments) AS total FROM  multi_payment_transactions  WHERE transaction_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'  ";
   $result = mysqli_query($conn,$TotalPatients);
    while ($row =mysqli_fetch_assoc($result))
        {

            $TOTAL_SALES=$row['total'];

          }




           $TotalPatients2="SELECT sum(other_payments) AS total FROM  multi_payment_transactions_multi  WHERE transaction_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result2 = mysqli_query($conn,$TotalPatients2);
    while ($row2 =mysqli_fetch_assoc($result2))
        {

            $TOTAL_SALES2=$row2['total'];

          }

$my_final_total=(float)$TOTAL_SALES + (float)$TOTAL_SALES2 ;
          
           echo (number_format($my_final_total,2));




//closing the connection
mysqli_close($conn);

?>