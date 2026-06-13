<?php
session_start();
include("../db_conn/db.php");
include("../db_conn/db2.php");




$PAYMENT_MODE=$_POST['payment_mode'];
$Total=$_POST['totals'];
//$AMOUNT_TENDERED=$_POST['amount_tendered'];
$CLIENT_NAME=$_POST['client_name'];
$MY_BILL_STATUS="UNPAID";
$pick_user_name=$_SESSION['userName'];

date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME

$query_one="INSERT INTO sales_transfer (my_date,my_time,bill_status,served_by,payment_mode,receipt_total,client_name) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$PAYMENT_MODE','$Total','$CLIENT_NAME') ";
if(mysqli_query($conn, $query_one)){


}else{
    echo mysqli_error($conn);
}
//To get the last insert id and use it as foreign key in second insert
$Last_Insert_Id=$conn->insert_id;
echo "$Last_Insert_Id";


//SHOP 2 INSERT
$query_one2="INSERT INTO sales_transfer_from_other_shops (my_date,my_time,bill_status,served_by,payment_mode,receipt_total,client_name) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$PAYMENT_MODE','$Total','$CLIENT_NAME') ";
if(mysqli_query($conn2, $query_one2)){


}else{
    echo mysqli_error($conn2);
}
//To get the last insert id and use it as foreign key in second insert
$Last_Insert_Id2=$conn2->insert_id;
echo "$Last_Insert_Id2";


//....................................................................................................//


$relation_list=$_POST['data'];


for ($x=0; $x <count($relation_list) ; $x++) {

    $Product_Name = $relation_list[$x]['pname'];
    $selling_price = $relation_list[$x]['price'];
    $qty = $relation_list[$x]['qty'];
    $total = $relation_list[$x]['sub_tot'];
    $db_stock_value = $relation_list[$x]['db_qty'];
    $db_stock_id = $relation_list[$x]['db_id'];
    $db_stock_buying_price = $relation_list[$x]['db_buying_price'];
    $Total_Vat = $relation_list[$x]['total_tax'];
    $Vat_Rate = $relation_list[$x]['tax_rate'];


   // echo $db_stock_buying_price;
    if ($Product_Name != "" || $selling_price !="" || $qty !="" || $total !="") {
        //GETTING COST PRICE PLUS QUANTITY
        $my_tot=$db_stock_buying_price *$qty;

      
        
        $query = "INSERT INTO sales_item_transfer (
        product_name,
        purchase_id,
        selling_price,
        qty,
        total,
        buying_price,
        cost_price_total,
        vat_total,
        vat_rate,
        sold_by,
        product_primary_key,
        my_date,
        custom_time,
        bill_status
        
         ) VALUES(
         '$Product_Name',
         '$Last_Insert_Id',
         '$selling_price',
         '$qty','$total',
         '$db_stock_buying_price',
         '$my_tot',
         '$Total_Vat',
         '$Vat_Rate',
         '$pick_user_name',
         '$db_stock_id',
         '$my_date',
         '$my_time',
         '$MY_BILL_STATUS'
        
        
          ) ";
        if (mysqli_query($conn, $query)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn);

        }


        //SHOP 2 INSERT
        $query2 = "INSERT INTO sales_item_transfer_from_other_shops (
        product_name,
        purchase_id,
        selling_price,
        qty,
        total,
        buying_price,
        cost_price_total,
        vat_total,
        vat_rate,
        sold_by,
        product_primary_key,
        my_date,
        custom_time,
        bill_status
        
         ) VALUES(
         '$Product_Name',
         '$Last_Insert_Id2',
         '$selling_price',
         '$qty','$total',
         '$db_stock_buying_price',
         '$my_tot',
         '$Total_Vat',
         '$Vat_Rate',
         '$pick_user_name',
         '$db_stock_id',
         '$my_date',
         '$my_time',
         '$MY_BILL_STATUS'
        
        
          ) ";
        if (mysqli_query($conn2, $query2)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn2);

        }

    }

    //STOCK DEDUCTION AFTER SELLING
    $final_quantity=(int)$db_stock_value - (int)$qty;
    $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    if (mysqli_query($conn, $query5)) {

    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}


mysqli_close($conn);

?>

