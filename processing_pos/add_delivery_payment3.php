<?php

session_start();
include("../db_conn/db.php");


    $CLIENTNAME=$_POST['clientName'];
	$AMOUNT_TO_PAY=$_POST['amount_to_pay'];
    $THE_PAYMENT_MODE=$_POST['the_payment_mode'];
	$pick_user_name=$_SESSION['userName'];
    $THE_TRANSACTION_MODEL="LIPA MDOGO";
    $Last_Insert_Id="0";
	
date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME


$THE_TABLE_IS="sales_item";

$INSERT_TO_TRANSACTION_TABLE="INSERT INTO n_payments(
    payment_mode,
    payment_date,
    payment_time,
    the_amount,
    posted_by,
    for_which_table,
    transaction_type,
    transaction_model,
    my_foreign_key,
    client_name
) VALUES(
    '".$THE_PAYMENT_MODE."',
    '".$my_date."',
    '".$my_time."',
    '".$AMOUNT_TO_PAY."',
    '".$pick_user_name."',
    '".$THE_TABLE_IS."',
    '".$THE_PAYMENT_MODE."',
    '".$THE_TRANSACTION_MODEL."',
    '".$Last_Insert_Id."',
    '".$CLIENTNAME."'
)";

mysqli_query($conn, $INSERT_TO_TRANSACTION_TABLE);







                                 //GETTING THE TOTAL PAID 
                                $Get_payments="SELECT SUM(the_amount) as paid_amount FROM n_payments WHERE client_name='".$CLIENTNAME."' AND transaction_model='".$THE_TRANSACTION_MODEL."' ";
                                 $result_payments = mysqli_query($conn, $Get_payments); 
                                 while($row_payments = mysqli_fetch_array($result_payments)) {
                                    $MY_TOTAL_PAID=(float)$row_payments["paid_amount"];
                                 }



                                 $Get_total_due="SELECT SUM(total) as total_due FROM sales_item WHERE client_name='".$CLIENTNAME."' AND transaction_model='".$THE_TRANSACTION_MODEL."' ";
                                 $result_dues = mysqli_query($conn, $Get_total_due); 
                                 while($row_dues = mysqli_fetch_array($result_dues)) {
                                    $MY_TOTAL_DUE=(float)$row_dues["total_due"];
                                 }

                                $MY_CALCS=$MY_TOTAL_DUE - $MY_TOTAL_PAID;
                                echo "$MY_TOTAL_DUE - $MY_TOTAL_PAID =$MY_CALCS ";
                                 if ($MY_CALCS <=0 ) {
                                    $TEMP_STS="PAID";
                                      $UPDATE_STATUS="UPDATE sales_item SET bill_status='".$TEMP_STS."' WHERE client_name='".$CLIENTNAME."'  AND transaction_model='".$THE_TRANSACTION_MODEL."' ";
                                      mysqli_query($conn, $UPDATE_STATUS); 
                                 }













mysqli_close($conn);

?>