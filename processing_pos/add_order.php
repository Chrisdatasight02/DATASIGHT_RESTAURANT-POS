<?php


include("../db_conn/db.php");


    $ExpenseName=$_POST['expenseName'];
	$Amount=$_POST['amount'];
	$BALANCE=$_POST['balance'];
	$DEPOSIT=$_POST['deposit'];
	$PAYMENT=$_POST['payment'];
	$CUSTOMER_NAME=$_POST['customer_name'];
	date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME
	

$query="INSERT INTO orders (name,amount,my_date,balance,deposit,mode,customer) VALUES('$ExpenseName','$Amount','$custom_date','$BALANCE','$DEPOSIT','$PAYMENT','$CUSTOMER_NAME') ";



if(mysqli_query($conn, $query)){
    echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}


$Last_Insert_Id=$conn->insert_id;



$query2="INSERT INTO orders_statement (initial_amount,payment,balance,my_date,my_time,payment_mode,tracking_id) VALUES('$Amount','$DEPOSIT','$BALANCE','$custom_date','$custom_time','$PAYMENT','$Last_Insert_Id') ";


if(mysqli_query($conn, $query2)){
 //   echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>