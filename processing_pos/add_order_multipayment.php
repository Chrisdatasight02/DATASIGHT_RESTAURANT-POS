<?php


include("../db_conn/db.php");


    $ExpenseName=$_POST['expenseName'];
	$Amount=$_POST['amount'];
	$BALANCE=$_POST['balance'];
	$MULTIPAYMENT_CASH_GIVEN=$_POST['multipayment_cash_given'];
	$MULTIPAYMENT_MPESA_GIVEN=$_POST['multipayment_mpesa_given'];
	$PAYMENT=$_POST['payment'];
	$CUSTOMER_NAME=$_POST['customer_name'];
	date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME
	

$query="INSERT INTO orders_multipayment (name,amount,my_date,balance,cash,mpesa,customer) VALUES('$ExpenseName','$Amount','$custom_date','$BALANCE','$MULTIPAYMENT_CASH_GIVEN','$MULTIPAYMENT_MPESA_GIVEN','$CUSTOMER_NAME') ";



if(mysqli_query($conn, $query)){
    echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}


$Last_Insert_Id=$conn->insert_id;



$query2="INSERT INTO orders_statement_multipayment (initial_amount,cash,mpesa,balance,my_date,my_time,tracking_id) VALUES('$Amount','$MULTIPAYMENT_CASH_GIVEN','$MULTIPAYMENT_MPESA_GIVEN','$BALANCE','$custom_date','$custom_time','$Last_Insert_Id') ";


if(mysqli_query($conn, $query2)){
 //   echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>