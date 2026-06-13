<?php
session_start();
include("../db_conn/db.php");


$CHANGE_GIVEN=0;
$PAYMENT_MODE=$_POST['payment_mode'];
$Total=$_POST['totals'];
$DATEVALUE=$_POST['dateValue'];
$CLIENT_NAME=$_POST['client_name'];
$MY_BILL_STATUS="UNPAID";
$MY_CUSTOM_STATUS="OWN_SHOP";
$pick_user_name=$_SESSION['userName'];


date_default_timezone_set('Africa/Nairobi');
        $my_date=$DATEVALUE; //DATE
        $my_time=date("h:i A"); //TIME


            //GET THE LAST SHIFT ID
         $get_last_id="SELECT id FROM shifts_tracking ORDER BY id DESC LIMIT 1";
 $the_shift_last_id=mysqli_query($conn,$get_last_id);
$fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
$my_shift_id=$fetched_shift_id['id'];



$query_one="INSERT INTO sales (
    my_date,
    my_time,
    bill_status,
    served_by,
    payment_mode,
    receipt_total,
    amount_tendered,
    change_given,
    shift_number
) VALUES(
'$my_date',
'$my_time',
'$MY_BILL_STATUS',
'$pick_user_name',
'$PAYMENT_MODE',
'$Total',
'$Total',
'$CHANGE_GIVEN',
'$my_shift_id'
) ";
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

      
        
        $query = "INSERT INTO sales_item(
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
        bill_status,
        payment_mode,
        the_shift_id,
        status,
        transaction_model,
        client_name,
        back_dated
        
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
         '$MY_BILL_STATUS',
         '$PAYMENT_MODE',
         '$my_shift_id',
         '$MY_CUSTOM_STATUS',
         '$PAYMENT_MODE',
         '$CLIENT_NAME',
         'YES'

        
        
          ) ";
        if (mysqli_query($conn, $query)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn);

        }

    }

    //STOCK DEDUCTION AFTER SELLING
    // $final_quantity=(int)$db_stock_value - (int)$qty;
    // $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    // if (mysqli_query($conn, $query5)) {

    // }else {
    //     echo "Error updating record: " . mysqli_error($conn);
    // }
}


mysqli_close($conn);

?>

