<?php

include("../db_conn/db.php");

if(isset($_POST["transaction_id"]))
{
    $output = '';
    $THE_ST="PAID";
    $qty=$_POST["Quantity"];
    $db_stock_id=$_POST["Product_primary_key"];



$GETTING_CLIENT_NAME="SELECT * FROM sales_item WHERE purchase_id='".$_POST["transaction_id"]."' LIMIT 1 " ;
       $FETCHING_CLIENT=mysqli_query($conn,$GETTING_CLIENT_NAME);
       if ($client_row=mysqli_fetch_assoc($FETCHING_CLIENT)) {
          $MY_CLIENT_NAME=$client_row['client_name'];
          $PAYMENT_MODE=$client_row['payment_mode'];
         
       }


       //CHECKING IF THERE IS A BALANCE BEFOR CLEARING
       $query1 = "SELECT SUM(the_amount) AS the_amount1 FROM n_payments WHERE client_name= '".$MY_CLIENT_NAME."' AND transaction_model='".$PAYMENT_MODE."' ";

    $result1 = mysqli_query($conn, $query1);
    $row_payments1 = mysqli_fetch_array($result1);
    $MY_TOTAL_PAID=$row_payments1["the_amount1"];


     $query2 = "SELECT SUM(total) AS the_amount2 FROM sales_item WHERE client_name= '".$MY_CLIENT_NAME."' AND payment_mode='".$PAYMENT_MODE."' ";

    $result2 = mysqli_query($conn, $query2); 
      $row_payments2 = mysqli_fetch_array($result2);
    $MY_TOTAL_DELIVERED=$row_payments2["the_amount2"];
    

  //CALCULATE TOTAL DELIVERED AND TOTAL PAID
 $IS_THERE_BALANCE=(float)$MY_TOTAL_DELIVERED - (float)$MY_TOTAL_PAID ; 


 if ($IS_THERE_BALANCE >0 ) {
     echo "1";
 }else{




   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "UPDATE sales_item SET bill_status= '".$THE_ST."' WHERE purchase_id= '".$_POST["transaction_id"]."'";

    $result = mysqli_query($conn, $query);



}


   


   
}



?>