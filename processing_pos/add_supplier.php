<?php

session_start();
include("../db_conn/db.php");


    $ExpenseName=$_POST['expenseName'];
	$Contact=$_POST['contact'];
    $Company=$_POST['company'];
	date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME


        $MY_CKECKS=$_SESSION['userRole'];
$USER_NAME=$_SESSION['userName'];
	

$query="INSERT INTO suppliers (name,contact,company,my_date,posted_by) VALUES('$ExpenseName','$Contact','$Company','$custom_date','$USER_NAME') ";

if(mysqli_query($conn, $query)){
    echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>