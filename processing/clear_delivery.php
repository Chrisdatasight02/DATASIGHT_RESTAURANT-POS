<?php
include("../db_conn/db.php");


$id=$_POST['supplier_id'];
$delivery_status="Delivery Paid";
date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME

$query="UPDATE sales_delivery SET bill_status='$delivery_status' WHERE id='$id'";

if (mysqli_query($conn, $query)) {
 echo "Record updated successfully";
}else {
      echo "Error Deleting record: " . mysqli_error($conn);
   }
     //mysqli_close($conn);


$STS="PAID";
$query2="UPDATE sales_item_delivery SET bill_status='$STS' WHERE purchase_id='$id'";

if (mysqli_query($conn, $query2)) {
  echo "Record updated successfully";
}else {
      echo "Error Deleting record: " . mysqli_error($conn);
   }
     mysqli_close($conn);


// $query="DELETE FROM category WHERE id='$id'";

// if (mysqli_query($conn, $query)) {
// 	echo "Record deleted successfully";
// }else {
//       echo "Error deleting record: " . mysqli_error($conn);
//    }
//    mysqli_close($conn);


?>