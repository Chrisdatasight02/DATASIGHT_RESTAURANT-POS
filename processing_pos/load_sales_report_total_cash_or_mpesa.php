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






$float_cash_mpesa_bank = (float)$cash_mpesa_bank;




echo number_format($float_cash_mpesa_bank,2);






//closing the connection
mysqli_close($conn);

?>








