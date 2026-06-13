<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$AUTHORISED="YES";

$query1="UPDATE sales_item_multi SET 
                       authorised='$AUTHORISED'
                       ";
mysqli_query($conn, $query1);                      



 $query2="UPDATE sales_item_direct_multi SET 
                       authorised='$AUTHORISED'
                       ";
  mysqli_query($conn, $query2);                     



$query3="UPDATE sales_item_multi_payment_multi SET 
                       authorised='$AUTHORISED'
                       ";                                             
mysqli_query($conn, $query3);




   mysqli_close($conn);


?>