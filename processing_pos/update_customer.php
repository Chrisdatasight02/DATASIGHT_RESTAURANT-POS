<?php
include("../db_conn/db.php");


$Id=$_POST['expense_id'];
$Name=$_POST['expenseName'];
$Contact=$_POST['contact'];


$query="UPDATE customers SET 
                       name='$Name', 
                       contact='$Contact'
                       WHERE id='$Id'";




if (mysqli_query($conn, $query)) {
	echo "Record updated successfully";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
   mysqli_close($conn);


?>