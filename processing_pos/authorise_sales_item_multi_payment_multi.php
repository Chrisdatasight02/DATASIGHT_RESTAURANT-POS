<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$AUTHORISED="YES";



 $SELECTING_STOCK="SELECT * FROM sales_item_multi_payment_multi WHERE id='".$TRANSACTION_ID."' " ;
       $the_product=mysqli_query($conn,$SELECTING_STOCK);
       if ($product_row=mysqli_fetch_assoc($the_product)) {
          $PURCHASE_ID=$product_row['purchase_id'];

         
          
       }



$query="UPDATE sales_item_multi_payment_multi SET 
                       authorised='$AUTHORISED'
                       WHERE id='$TRANSACTION_ID'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }





$query22="UPDATE multi_payment_transactions_multi SET 
                       authorised='$AUTHORISED'
                       WHERE purchase_id='$PURCHASE_ID'";

mysqli_query($conn, $query22);








   
   mysqli_close($conn);


?>