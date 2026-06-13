<?php

session_start();
require("../db_conn/db.php");

$TRANSACTION_ID=$_POST['the_id'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    

$counting_query="SELECT SUM(total) AS my_total FROM sales_item WHERE purchase_id='".$TRANSACTION_ID."'";
$my_results=mysqli_query($conn,$counting_query);
$my_rows=mysqli_fetch_array($my_results);
$MY_TOTAL=$my_rows['my_total'];
 

 echo $MY_TOTAL;



//closing the connection
mysqli_close($conn);

?>








