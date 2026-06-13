<?php
include("../db_conn/db.php");
//include("../db_conn/db2.php");


$id=$_POST['product_id'];


$query="DELETE FROM product WHERE id='$id'";

if (mysqli_query($conn, $query)) {
  echo "1";
}else {
      echo "Error Deleting record: " . mysqli_error($conn);
   }







?>