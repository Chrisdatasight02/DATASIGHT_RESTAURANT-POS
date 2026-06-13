<?php
session_start();
include("../db_conn/db.php");

$Total=$_POST['totals'];

$pick_user_name=$_SESSION['userName'];

date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME

$query_one="INSERT INTO sales_receive (my_date,my_time,served_by,receipt_total) VALUES('$my_date','$my_time','$pick_user_name','$Total') ";
if(mysqli_query($conn, $query_one)){


}else{
    echo mysqli_error($conn);
}
//To get the last insert id and use it as foreign key in second insert
$Last_Insert_Id=$conn->insert_id;
echo "$Last_Insert_Id";


//....................................................................................................//


$relation_list=$_POST['data'];


for ($x=0; $x <count($relation_list) ; $x++) {

    $Product_Name = $relation_list[$x]['pname'];
    $cost_price = $relation_list[$x]['price'];
    $qty = $relation_list[$x]['qty'];
    $total = $relation_list[$x]['sub_tot'];
    $db_stock_value = $relation_list[$x]['db_qty'];
    $db_stock_id = $relation_list[$x]['db_id'];
    $db_stock_buying_price = $relation_list[$x]['db_buying_price'];
    $Total_Vat = $relation_list[$x]['total_tax'];
    $Vat_Rate = $relation_list[$x]['tax_rate'];


   // echo $db_stock_buying_price;
    if ($Product_Name != "" || $cost_price !="" || $qty !="" || $total !="") {
        //GETTING COST PRICE PLUS QUANTITY
        $my_tot=$db_stock_buying_price *$qty;

      
        
        $query = "INSERT INTO sales_item_receive(
        product_name,
        purchase_id,
        cost_price,
        qty,
        total,
        received_by,
        product_primary_key,
        my_date,
        custom_time
        
         ) VALUES(
         '$Product_Name',
         '$Last_Insert_Id',
         '$cost_price',
         '$qty',
         '$total',
         '$pick_user_name',
         '$db_stock_id',
         '$my_date',
         '$my_time'
         
          ) ";
        if (mysqli_query($conn, $query)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn);

        }

    }

    //STOCK ADDITION AFTER RECEIVING
    $final_quantity=(float)$db_stock_value + (float)$qty;
    $query5="UPDATE product SET quantity='$final_quantity',price_cost='".$cost_price."' WHERE id='$db_stock_id'";
    if (mysqli_query($conn, $query5)) {

    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}


mysqli_close($conn);

?>

