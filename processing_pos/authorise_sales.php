<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$AUTHORISED="NO";

$query="UPDATE sales_item SET 
                       back_dated='$AUTHORISED'
                       WHERE purchase_id='$TRANSACTION_ID'";


  $SELECTING_STOCK="SELECT * FROM sales_item WHERE purchase_id='".$TRANSACTION_ID."' " ;
      $result = mysqli_query($conn, $SELECTING_STOCK); 
     while($row = mysqli_fetch_array($result)) {

     $the_qty= $row["qty"]; 
     $the_product_primary_key= $row["product_primary_key"]; 

      $SELECTING_STOCK2="SELECT * FROM product WHERE id='".$the_product_primary_key."' " ;
       $the_product=mysqli_query($conn,$SELECTING_STOCK2);
       if ($product_row=mysqli_fetch_assoc($the_product)) {
          $REAL_QTY=$product_row['quantity'];
          mysqli_free_result($the_product);
          
       }


    //STOCK DEDUCTION AFTER SELLING
    $final_quantity=(float)$REAL_QTY - (float)$the_qty;
    $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$the_product_primary_key'";
    if (mysqli_query($conn, $query5)) {

    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }

     }                      




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
   mysqli_close($conn);


?>