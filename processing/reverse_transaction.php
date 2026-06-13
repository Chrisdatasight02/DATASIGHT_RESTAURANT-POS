<?php
include("../db_conn/db.php");


$QQ=$_POST['product_id'];
$MY_QTY=$_POST['MY_QTY'];

$SOLD_QTY="";
$DB_QTY="";

  $sql = "SELECT * FROM sales_item WHERE id = '".$QQ."'";
  $result = mysqli_query($conn, $sql); 

if (mysqli_num_rows($result) > 0) {
  // output data of each row
  while($row = mysqli_fetch_assoc($result)) {
    $SOLD_QTY=$row['qty'];
      $MY_PRODUCT_KEY=$row['product_primary_key'];
    
  //  echo $SOLD_QTY;
   // echo $DATABASE_ID;
  }

} else {
  echo "0 results";
}


 $sql2 = "SELECT * FROM product WHERE id = '".$MY_PRODUCT_KEY."'";
  $result2 = mysqli_query($conn, $sql2); 

if (mysqli_num_rows($result2) > 0) {
  // output data of each row
  while($row2 = mysqli_fetch_assoc($result2)) {
    $DB_QTY=$row2['quantity'];
    //echo $DB_QTY;
    // echo "out";
  }

} else {
  echo "0 results";
}


$RESULTS=(int)$DB_QTY + (int)$SOLD_QTY;
echo $RESULTS;




    
   $query23="UPDATE product SET 
                       quantity='$RESULTS'
                       WHERE id='$MY_PRODUCT_KEY'";


if (mysqli_query($conn, $query23)) {
	echo $query23;
}else {
      echo "Error reversing the transaction: " . mysqli_error($conn);
   }


   $query7="DELETE FROM sales_item WHERE id='$QQ'";

if (mysqli_query($conn, $query7)) {
  echo "Record Reversed successfully";
}else {
      echo "Error Reversing the transaction: " . mysqli_error($conn);
   }
   
   $deleting_two="DELETE FROM sales_item WHERE purchase_id='".$QQ."'";
mysqli_query($conn,$deleting_two);

$deleting_three="DELETE FROM sales_item_stock_tracking WHERE purchase_id='".$QQ."'";
mysqli_query($conn,$deleting_three);
   
   



?>