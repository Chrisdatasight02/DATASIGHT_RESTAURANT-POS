<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];

$AUTHORISED="NO";




       $query4="DELETE FROM n_payments  
                       WHERE my_foreign_key='$TRANSACTION_ID'";

mysqli_query($conn, $query4);



//RETURNING THE STOCK
   $SELECTING_STOCK="SELECT * FROM sales_item WHERE purchase_id='".$_POST['transaction_id']."' " ;
       $the_product=mysqli_query($conn,$SELECTING_STOCK);
       while($row = mysqli_fetch_array($the_product)){
           $THE_QTY= $row["qty"];
            $PRODUCT_PRIMARY_KEY= $row["product_primary_key"];
            $THE_STATUS= $row["status"];

              $SELECTING_STOCK2="SELECT * FROM product WHERE id='".$PRODUCT_PRIMARY_KEY."' " ;
       $the_product2=mysqli_query($conn,$SELECTING_STOCK2);
       if ($product_row2=mysqli_fetch_assoc($the_product2)) {
          $REAL_QTY=$product_row2['quantity'];
          $my_final_qty=(float)$THE_QTY + (float)$REAL_QTY;

          if ($THE_STATUS !=="OTHER_SHOPS") {
                $UPDATING_QTY="UPDATE product SET quantity='".$my_final_qty."' WHERE id='".$PRODUCT_PRIMARY_KEY."' ";
         
          if (mysqli_query($conn, $UPDATING_QTY)) {
      echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
          }
          
         
       }

       }  




$query="DELETE FROM sales_item  
                       WHERE purchase_id='$TRANSACTION_ID'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }








   mysqli_close($conn);


?>