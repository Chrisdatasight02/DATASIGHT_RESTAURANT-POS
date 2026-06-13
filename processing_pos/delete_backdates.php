<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$AUTHORISED="NO";




       $query4="DELETE FROM n_payments  
                       WHERE my_foreign_key='$TRANSACTION_ID'";

mysqli_query($conn, $query4);



$query="DELETE FROM sales_item  
                       WHERE purchase_id='$TRANSACTION_ID'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }








   mysqli_close($conn);


?>