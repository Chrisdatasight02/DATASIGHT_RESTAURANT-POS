<?php

session_start();
include("../db_conn/db.php");


    $ExpenseName=$_POST['expenseName'];
	$Contact=$_POST['contact'];
    $Company=$_POST['company'];
    $Email=$_POST['email'];
    $vat_number=$_POST['vat'];
    $pin_number=$_POST['pin'];
    $address_number=$_POST['address'];
    $my_city=$_POST['city'];
    $my_state=$_POST['state'];
    $my_country=$_POST['country'];

	date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME


        $MY_CKECKS=$_SESSION['userRole'];
$USER_NAME=$_SESSION['userName'];
	

$query="INSERT INTO customers (name,contact,company,email,vat,pin,address,city,state,country,my_date,posted_by) VALUES('$ExpenseName','$Contact', '$Company','$Email','$vat_number','$pin_number','$address_number', '$my_city','$my_state', '$my_country','$custom_date','$USER_NAME') ";



if(mysqli_query($conn, $query)){
    echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>