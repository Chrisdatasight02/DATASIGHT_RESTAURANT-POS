<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$RECONCILED="YES";

$query="UPDATE sales_item_multi_payment_multi SET 
                       reconciled='$RECONCILED'
                       WHERE id='$TRANSACTION_ID'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
   mysqli_close($conn);


?>