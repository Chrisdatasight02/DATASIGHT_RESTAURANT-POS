<?php
include("../db_conn/db.php");

session_start();
if (! isset($_SESSION['userNameId'])){
    header("Location: login/index.php");
}


$Id=$_POST['id'];
$USERNAME=$_POST['UserName'];
$PASSWORD=$_POST['password'];
$ROLE=$_POST['role'];
$PASS=md5($PASSWORD);

$query="UPDATE login SET username='$USERNAME', password='$PASS',role='$ROLE' WHERE id='$Id'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
   mysqli_close($conn);


?>