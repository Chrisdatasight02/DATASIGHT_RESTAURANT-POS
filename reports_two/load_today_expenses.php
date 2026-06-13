<?php

session_start();
require("../db_conn/db.php");




// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];


 
 $TotalExpenses="SELECT sum(amount) AS total FROM expenses WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' ";
   $result = mysqli_query($conn,$TotalExpenses);
    while ($row =mysqli_fetch_assoc($result))
        {

            $TOTAL_EXPENSES=$row['total'];

          }

          
           echo (number_format($TOTAL_EXPENSES,2));




//closing the connection
mysqli_close($conn);

?>