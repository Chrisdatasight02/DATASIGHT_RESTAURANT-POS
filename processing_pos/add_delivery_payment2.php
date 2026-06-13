<?php

session_start();
include("../db_conn/db.php");


    $CLIENTNAME=$_POST['clientName'];
	$THE_PAYMENT_MODE=$_POST['the_payment_mode'];
    $AMOUNT_TO_PAY=$_POST['amount_to_pay'];
	$pick_user_name=$_SESSION['userName'];
	
date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME


$query="INSERT INTO deliveries_payments_updated2 (amount,paid_for_which_client,payment_date,payment_time,paid_by,payment_mode) VALUES('$AMOUNT_TO_PAY','$CLIENTNAME','$my_date','$my_time','$pick_user_name','$THE_PAYMENT_MODE') ";

if(mysqli_query($conn, $query)){
    echo "1";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>