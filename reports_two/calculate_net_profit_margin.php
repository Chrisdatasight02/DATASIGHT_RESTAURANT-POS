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
$THE_ST="**";

 //FOR CASH,MPESA AND BANK TRANSACTIONS
 $TotalPatients="SELECT sum(total) AS total_one,sum(cost_price_total) AS total_two FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND status !='".$THE_ST."' ";
   $result = mysqli_query($conn,$TotalPatients);
    $row =mysqli_fetch_assoc($result);
            $TOTAL_SALES=$row['total_one'];
             $TOTAL_COST_PRICE=$row['total_two'];


     $PROFIT_MARGIN= $TOTAL_SALES - $TOTAL_COST_PRICE;  


//FOR MULTIPAYMENT TRANSACTIONS
      $Multipayments="SELECT sum(total) AS total_one_multipayment,sum(cost_price_total) AS total_two_multipayment FROM sales_item_multi_payment  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND status !='".$THE_ST."' ";
   $result_multipayment = mysqli_query($conn,$Multipayments);
    $row_multipayment =mysqli_fetch_assoc($result_multipayment);
            $TOTAL_SALES_MULTIPAYMENT=$row_multipayment['total_one_multipayment'];
             $TOTAL_COST_PRICE_MULTIPAYMENT=$row_multipayment['total_two_multipayment'];    

          $PROFIT_MARGIN_MULTIPAYMENT= $TOTAL_SALES_MULTIPAYMENT - $TOTAL_COST_PRICE_MULTIPAYMENT;




          //FOR DIRECT TRANSACTIONS
      $directs="SELECT sum(total) AS total_one_directs,sum(cost_price_total) AS total_two_directs FROM sales_item_direct  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND status !='".$THE_ST."' ";
   $result_directs = mysqli_query($conn,$directs);
    $row_directs =mysqli_fetch_assoc($result_directs);
            $TOTAL_SALES_DIRECTS=$row_directs['total_one_directs'];
             $TOTAL_COST_PRICE_DIRECTS=$row_directs['total_two_directs'];    

          $PROFIT_MARGIN_DIRECTS= $TOTAL_SALES_DIRECTS - $TOTAL_COST_PRICE_DIRECTS;





//FOR PAID DELIVERY TRANSACTIONS
      $Deliveries="SELECT sum(total) AS total_one_delivery,sum(cost_price_total) AS total_two_delivery FROM  sales_item_delivery  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND bill_status='".$deliveries_paid_status."' ";
   $result_delivery = mysqli_query($conn,$Deliveries);
    $row_delivery =mysqli_fetch_assoc($result_delivery);
            $TOTAL_SALES_DELIVERY=$row_delivery['total_one_delivery'];
             $TOTAL_COST_PRICE_DELIVERY=$row_delivery['total_two_delivery'];

             $PROFIT_MARGIN_DELIVERY=$TOTAL_SALES_DELIVERY - $TOTAL_COST_PRICE_DELIVERY;


          $FINAL_PROFITS= $PROFIT_MARGIN + $PROFIT_MARGIN_MULTIPAYMENT + $PROFIT_MARGIN_DIRECTS  ;

          

               $TotalExpenses="SELECT sum(amount) AS total_expenses FROM expenses WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' ";
   $result_expenses = mysqli_query($conn,$TotalExpenses);
    while ($row_expenses =mysqli_fetch_assoc($result_expenses))
        {

            $TOTAL_EXPENSES=$row_expenses['total_expenses'];

          }


          $PROFIT_LESS_EXPENSES=$FINAL_PROFITS - $TOTAL_EXPENSES;

          
           echo (number_format($PROFIT_LESS_EXPENSES,2));




//closing the connection
mysqli_close($conn);

?>