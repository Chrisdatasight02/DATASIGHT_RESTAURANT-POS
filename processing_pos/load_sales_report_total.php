<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 

$select_query = "SELECT sum(total) as totals FROM sales_item WHERE my_date BETWEEN '$START_DATE' AND '$STOP_DATE'  "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "0";
 }else{

 $roww=mysqli_fetch_assoc($result);
          
       //  echo number_format($roww['totals'],2);

         $cash_mpesa_bank=$roww['totals'];

}




//for multipayments
$select_query2 = "SELECT sum(total) as totals2 FROM sales_item_multi_payment WHERE my_date BETWEEN '$START_DATE' AND '$STOP_DATE'  "; 
 
$result2 = mysqli_query($conn, $select_query2); 

if($result2->num_rows === 0){
   echo "0";
 }else{

 $roww2=mysqli_fetch_assoc($result2);
          
        // echo number_format($roww2['totals2'],2);

         $multipayments=$roww2['totals2'];

}


//for directs
$select_query3 = "SELECT sum(total) as totals3 FROM sales_item_direct WHERE my_date BETWEEN '$START_DATE' AND '$STOP_DATE'  "; 
 
$result3 = mysqli_query($conn, $select_query3); 

if($result3->num_rows === 0){
   echo "0";
 }else{

 $roww3=mysqli_fetch_assoc($result3);
          
        // echo number_format($roww3['totals3'],2);

         $directs=$roww3['totals3'];

}


$float_cash_mpesa_bank = (float)$cash_mpesa_bank;
$float_multipayments = (float)$multipayments;
$float_directs = (float)$directs;

$Totalss=$float_cash_mpesa_bank + $float_multipayments + $float_directs;

echo number_format($Totalss,2);






//closing the connection
mysqli_close($conn);

?>








