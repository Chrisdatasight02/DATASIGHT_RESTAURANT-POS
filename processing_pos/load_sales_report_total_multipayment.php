<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 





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






echo number_format($multipayments,2);






//closing the connection
mysqli_close($conn);

?>








