<?php

session_start();
require("../db_conn/db.php");


//$PAYMENT="MPESA";

// $START_DATE=$_POST['START_DATE'];
// $STOP_DATE=$_POST['STOP_DATE'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$IS_AUTHORISED="YES";

 
$TotalPatients = "SELECT * FROM sales_item_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised ='" . $IS_AUTHORISED . "'";
$result = mysqli_query($conn, $TotalPatients);

if ($result) {
    $numRows = mysqli_num_rows($result);
   // echo "Number of rows: " . $numRows;
    if ((float)$numRows>0) {
       // echo "records Exists";
    }else{
       // echo "No records Found";
    }
} else {
    echo "Query failed: " . mysqli_error($conn);
}






$TotalPatients2 = "SELECT * FROM sales_item_direct_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised ='" . $IS_AUTHORISED . "'";
$result2 = mysqli_query($conn, $TotalPatients2);

if ($result2) {
    $numRows2 = mysqli_num_rows($result2);
   // echo "Number of rows: " . $numRows2;
    if ((float)$numRows2>0) {
       // echo "records Exists";
    }else{
      //  echo "No records Found";
    }
} else {
    echo "Query failed: " . mysqli_error($conn);
}





$TotalPatients3 = "SELECT * FROM sales_item_multi_payment_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND authorised ='" . $IS_AUTHORISED . "'";
$result3 = mysqli_query($conn, $TotalPatients3);

if ($result3) {
    $numRows3 = mysqli_num_rows($result3);
   // echo "Number of rows: " . $numRows3;
    if ((float)$numRows3>0) {
     //   echo "records Exists";
    }else{
      //  echo "No records Found";
    }
} else {
    echo "Query failed: " . mysqli_error($conn);
}


//echo '$numRows !=="0" ';

 // if ($numRows !="0" || $numRows2 !="0" || $numRows3 !="0" ) {

    if ($numRows !="0" && $numRows2 !="0" && $numRows3 !="0" ) {


        $PAYMENT_MPESA="MPESA";
$PAYMENT_CASH="CASH";
$PAYMENT_BANK="BANK";
    
   // echo "Do the totals";
      $TotalPatients="SELECT sum(total) AS total_one FROM sales_item_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT_MPESA."' ";
   $result = mysqli_query($conn,$TotalPatients);
    $row =mysqli_fetch_assoc($result);
            $TOTAL_SALES=$row['total_one'];

             $TotalPatients_two="SELECT sum(total) AS total_two FROM sales_item_multi  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."' AND payment_mode='".$PAYMENT_CASH."' ";
   $result_two = mysqli_query($conn,$TotalPatients_two);
    $row_two =mysqli_fetch_assoc($result_two);
            $TOTAL_SALES_TWO=$row_two['total_two'];


             $TotalPatients_two_two="SELECT sum(total) AS total_two_two FROM sales_item_direct_multi  WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'  ";
   $result_two_two = mysqli_query($conn,$TotalPatients_two_two);
    $row_two_two =mysqli_fetch_assoc($result_two_two);
            $TOTAL_SALES_TWO_BANK_DIRECT=$row_two_two['total_two_two'];


             $TotalPatients_three="SELECT sum(total) AS total_three FROM sales_item_multi_payment_multi WHERE my_date BETWEEN '".$START_DATE."' AND  '".$STOP_DATE."'";
   $result_three = mysqli_query($conn,$TotalPatients_three);
    $row_three =mysqli_fetch_assoc($result_three);
            $TOTAL_SALES_THREE=$row_three['total_three'];



            $FINAL_TOTAL=(float)$TOTAL_SALES + (float)$TOTAL_SALES_TWO +(float)$TOTAL_SALES_THREE + (float)$TOTAL_SALES_TWO_BANK_DIRECT ;


          
          echo (number_format($FINAL_TOTAL,2));




}else{
    echo ".";
}





          
         //  echo (number_format($TOTAL_SALES,2));




//closing the connection
mysqli_close($conn);

?>