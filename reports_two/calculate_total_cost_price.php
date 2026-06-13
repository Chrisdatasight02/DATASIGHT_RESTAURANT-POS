<?php

session_start();
require("../db_conn/db.php");


$PAYMENT_MPESA="MPESA";
$PAYMENT_CASH="CASH";
$PAYMENT_BANK="BANK";
$deliveries_paid_status="PAID";
$deliveries_unpaid_status="UNPAID";
 $IS_AUTHORIZED="YES";
// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];


 //FOR CASH,MPESA AND BANK TRANSACTIONS
 $TotalPatients="SELECT sum(total) AS total_one,sum(cost_price_total) AS total_two FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' ";
   $result = mysqli_query($conn,$TotalPatients);
    $row =mysqli_fetch_assoc($result);
           // $TOTAL_SALES=$row['total_one'];
             $TOTAL_COST_PRICE=$row['total_two'];


     //$PROFIT_MARGIN= $TOTAL_SALES - $TOTAL_COST_PRICE;  


//FOR MULTIPAYMENT TRANSACTIONS
      $Multipayments="SELECT sum(total) AS total_one_multipayment,sum(cost_price_total) AS total_two_multipayment FROM sales_item_multi_payment  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' ";
   $result_multipayment = mysqli_query($conn,$Multipayments);
    $row_multipayment =mysqli_fetch_assoc($result_multipayment);
          //  $TOTAL_SALES_MULTIPAYMENT=$row_multipayment['total_one_multipayment'];
             $TOTAL_COST_PRICE_MULTIPAYMENT=$row_multipayment['total_two_multipayment'];    

         // $PROFIT_MARGIN_MULTIPAYMENT= $TOTAL_SALES_MULTIPAYMENT - $TOTAL_COST_PRICE_MULTIPAYMENT;




             //FOR MULTIPAYMENT TRANSACTIONS
      $directs7="SELECT sum(cost_price_total) AS total_two_directs FROM sales_item_direct  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' ";
   $result_directs7 = mysqli_query($conn,$directs7);
    $row_directs7 =mysqli_fetch_assoc($result_directs7);
          
             $TOTAL_COST_PRICE_DIRECTS7=$row_directs7['total_two_directs'];    

         // $PROFIT_MARGIN_MULTIPAYMENT= $TOTAL_SALES_MULTIPAYMENT - $TOTAL_COST_PRICE_MULTIPAYMENT;




     $directs="SELECT sum(cost_price_total) AS total_five_directs4 FROM sales_item_multi_payment_multi  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_directs = mysqli_query($conn,$directs);
    $row_directs =mysqli_fetch_assoc($result_directs);
          //  $TOTAL_SALES_MULTIPAYMENT=$row_directs['total_one_multipayment'];
             $TOTAL_COST_PRICE_DIRECTS=$row_directs['total_five_directs4'];  





            
               $directs_back="SELECT sum(cost_price_total) AS total_five_directs FROM sales_item_direct_multi   WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_directs_back = mysqli_query($conn,$directs_back);
    $row_directs_back =mysqli_fetch_assoc($result_directs_back);
         
             $TOTAL_COST_PRICE_DIRECTS_BACK=$row_directs_back['total_five_directs']; 





                 $directs_back8="SELECT sum(cost_price_total) AS total_five_directs8 FROM sales_item_multi   WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised='".$IS_AUTHORIZED."' ";
   $result_directs_back8 = mysqli_query($conn,$directs_back8);
    $row_directs_back8 =mysqli_fetch_assoc($result_directs_back8);
         
             $TOTAL_COST_PRICE_DIRECTS_8=$row_directs_back8['total_five_directs8'];          










          $FINAL_TOTAL_COST= (float)$TOTAL_COST_PRICE + (float)$TOTAL_COST_PRICE_MULTIPAYMENT + (float)$TOTAL_COST_PRICE_DIRECTS + (float)$TOTAL_COST_PRICE_DIRECTS7 + (float)$TOTAL_COST_PRICE_DIRECTS_BACK + (float)$TOTAL_COST_PRICE_DIRECTS_8;

         

          
           echo (number_format($FINAL_TOTAL_COST,2));




//closing the connection
mysqli_close($conn);

?>