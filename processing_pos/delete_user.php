<?php
include("../db_conn/db.php");


$id=$_POST['product_id'];


$query="DELETE FROM login WHERE id='$id'";

if (mysqli_query($conn, $query)) {
  echo "1";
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