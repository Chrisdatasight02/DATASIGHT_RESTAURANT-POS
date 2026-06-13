<?php


include("../db_conn/db.php");


    $amount_paying=$_POST['amount_paying'];
	$balance_paying=$_POST['balance_paying'];
	$order_id=$_POST['order_id'];

$payment=$_POST['payment'];

	$difference=$balance_paying - $amount_paying;
	
	date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME
	

$query="UPDATE orders SET balance='".$difference."' WHERE id='".$order_id."' ";



if(mysqli_query($conn, $query)){
    echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}





$query2="INSERT INTO orders_statement (initial_amount,payment,balance,my_date,my_time,payment_mode,tracking_id) VALUES('$balance_paying','$amount_paying','$difference','$custom_date','$custom_time','$payment','$order_id') ";


if(mysqli_query($conn, $query2)){
 //   echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>