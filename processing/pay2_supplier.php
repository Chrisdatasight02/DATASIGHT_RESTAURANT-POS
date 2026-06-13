
<?php
include("../db_conn/db.php");
//$connect = mysqli_connect("localhost", "root", "", "kevsoft_pos");
if(!empty($_POST))
{
    $output = '';
    $message = '';
    // $name = mysqli_real_escape_string($conn, $_POST["supplier_name"]);
    // $Product = mysqli_real_escape_string($conn, $_POST["supplier_product"]);
    // $Quantity = mysqli_real_escape_string($conn, $_POST["supplier_quantity"]);
    $Total= mysqli_real_escape_string($conn, $_POST["supplier_total"]);
    $ID= mysqli_real_escape_string($conn, $_POST["supplier_id"]);
    $Amount_To_Pay= mysqli_real_escape_string($conn, $_POST["amount_to_pay"]);

    $payment_method= mysqli_real_escape_string($conn, $_POST["payment_method"]);
    $notes= mysqli_real_escape_string($conn, $_POST["notes"]);

    $Calculatioins=$Total - $Amount_To_Pay;


        $query = "  
           UPDATE sales_suppliers   
           SET receipt_total='$Calculatioins'
              
           WHERE id='".$ID."'";
        $message = 'Data Updated';
  

    if(mysqli_query($conn, $query))
    {
        date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME

       echo $query2="INSERT INTO payments_supplier  (initial_amount,amount_paid,balance,tracking_supplier_id,date,time,payment_method,notes) VALUES('$Total','$Amount_To_Pay','$Calculatioins','$ID','$my_date','$my_time','$payment_method','$notes') ";
        mysqli_query($conn, $query2);
    }




//    if(mysqli_query($conn, $query2)){
//        echo "Inserted Successfully";
//    }else{
//        echo mysqli_error($conn);
//    }

    //echo $output;
    else{
        echo mysqli_connect_error();
}
}
?>


<!-- </body>
</html> -->
