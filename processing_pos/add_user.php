<?php


include("../db_conn/db.php");


    $UserName=$_POST['UserName'];
	$Description="N/A";
	$PASSWORD=md5($_POST['password']);
	$ROLE=$_POST['role'];
   

$query="INSERT INTO login (username,password,role) VALUES('$UserName','$PASSWORD','$ROLE') ";

if(mysqli_query($conn, $query)){
    echo "1";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>