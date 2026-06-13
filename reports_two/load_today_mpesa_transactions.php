<?php

session_start();
require("../db_conn/db.php");


$PAYMENT="MPESA";

// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$IS_AUTHORIZED="YES";
 
 $TotalPatients="SELECT sum(total) AS total FROM sales_item  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT."' ";
   $result = mysqli_query($conn,$TotalPatients);
    while ($row =mysqli_fetch_assoc($result))
        {

            $TOTAL_SALES=$row['total'];

          }


                $TotalPatients2="SELECT sum(mpesa_paid) AS total2 FROM multi_payment_transactions WHERE transaction_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'  ";
   $result2 = mysqli_query($conn,$TotalPatients2);
    while ($row2 =mysqli_fetch_assoc($result2))
        {

            $TOTAL_SALES2=$row2['total2'];

          }




                  $TotalPatients22="SELECT sum(mpesa_paid) AS total22 FROM multi_payment_transactions_multi WHERE transaction_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result22 = mysqli_query($conn,$TotalPatients22);
    while ($row22 =mysqli_fetch_assoc($result22))
        {

            $TOTAL_SALES22=$row22['total22'];

          }



            $TotalPatients99="SELECT sum(total) AS total99 FROM sales_item_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT."' AND authorised='".$IS_AUTHORIZED."' ";
   $result99 = mysqli_query($conn,$TotalPatients99);
    while ($row99 =mysqli_fetch_assoc($result99))
        {

            $TOTAL_SALES99=$row99['total99'];

          }





    $my_final_total=(float)$TOTAL_SALES + (float)$TOTAL_SALES2 + (float)$TOTAL_SALES22 + (float)$TOTAL_SALES99 ;
          
           echo (number_format($my_final_total,2));




//closing the connection
mysqli_close($conn);

?>