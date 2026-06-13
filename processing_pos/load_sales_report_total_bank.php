<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 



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



echo number_format($directs,2);






//closing the connection
mysqli_close($conn);

?>








