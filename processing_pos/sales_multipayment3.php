<?php
session_start();
include("../db_conn/db.php");



$THE_AMOUNT_ONE=$_POST['THE_AMOUNT_ONE'];
$THE_AMOUNT_TWO=$_POST['THE_AMOUNT_TWO'];
$THE_AMOUNT_THREE=$_POST['THE_AMOUNT_THREE'];
$DATEVALUE=$_POST['dateValue'];

$PAYMENT_MODE_ONE=$_POST['PAYMENT_MODE_ONE'];
$PAYMENT_MODE_TWO=$_POST['PAYMENT_MODE_TWO'];
$PAYMENT_MODE_THREE=$_POST['PAYMENT_MODE_THREE'];
$Total=$_POST['totals'];
$IS_BACKDATED="YES";


$MY_BILL_STATUS="PAID";
$pick_user_name=$_SESSION['userName'];

$THE_STATUS="OTHER_SHOPS";

$THE_TRANSACTION_MODEL="MULTIPAYMENT";
$THE_CHANGE_GIVEN=0;
date_default_timezone_set('Africa/Nairobi');
        $my_date=$DATEVALUE; //DATE
        $my_time=date("h:i A"); //TIME





        //GET THE LAST SHIFT ID
         $get_last_id="SELECT id FROM shifts_tracking ORDER BY id DESC LIMIT 1";
 $the_shift_last_id=mysqli_query($conn,$get_last_id);
$fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
$my_shift_id=$fetched_shift_id['id'];



$query_one="INSERT INTO sales (my_date,my_time,bill_status,served_by,payment_mode,receipt_total,amount_tendered,change_given,shift_number) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$THE_TRANSACTION_MODEL','$Total','$Total','$THE_CHANGE_GIVEN','$my_shift_id') ";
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
        $my_tot=(float)$db_stock_buying_price *(float)$qty;

      
        
        $query = "INSERT INTO sales_item (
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
         '$THE_TRANSACTION_MODEL',
         '$my_shift_id',
         '$THE_STATUS',
         '$THE_TRANSACTION_MODEL',
         '$IS_BACKDATED'
        
          ) ";
        if (mysqli_query($conn, $query)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn);

        }

    }









    //STOCK DEDUCTION AFTER SELLING
    // $final_quantity=(float)$db_stock_value - (float)$qty;
    // $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    // if (mysqli_query($conn, $query5)) {

    // }else {
    //     echo "Error updating record: " . mysqli_error($conn);
    // }



$PATIENT_NO="NONE";


  //stock tracking
         $query_tracking = "INSERT INTO sales_item_stock_tracking  (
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
        patient_number,
        bill_status,
        initial_qty,
        qty_sold,
        balance_after_selling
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
         '$PATIENT_NO',
         '$MY_BILL_STATUS',
         '$db_stock_value',
         '$qty',
         '$final_quantity'

          ) ";
           if (mysqli_query($conn, $query_tracking)) {


        } else {
           echo mysqli_error($conn);

        }






}

//TWO INSER THREE PAYMENT MODES


    $THE_TABLE_IS="sales_item";

$INSERT_TO_TRANSACTION_TABLE="INSERT INTO n_payments(
    payment_mode,
    the_amount,
    payment_date,
    payment_time,
    posted_by,
    for_which_table,
    transaction_type,
    transaction_model,
    my_foreign_key
) VALUES(
    '".$PAYMENT_MODE_ONE."',
    '".$THE_AMOUNT_ONE."',
    '".$my_date."',
    '".$my_time."',
    '".$pick_user_name."',
    '".$THE_TABLE_IS."',
    '".$PAYMENT_MODE_ONE."',
    '".$THE_TRANSACTION_MODEL."',
    '".$Last_Insert_Id."'
)";

mysqli_query($conn, $INSERT_TO_TRANSACTION_TABLE);




$INSERT_TO_TRANSACTION_TABLE2="INSERT INTO n_payments(
    payment_mode,
    the_amount,
    payment_date,
    payment_time,
    posted_by,
    for_which_table,
    transaction_type,
    transaction_model,
    my_foreign_key
) VALUES(
    '".$PAYMENT_MODE_TWO."',
    '".$THE_AMOUNT_TWO."',
    '".$my_date."',
    '".$my_time."',
    '".$pick_user_name."',
    '".$THE_TABLE_IS."',
    '".$PAYMENT_MODE_TWO."',
    '".$THE_TRANSACTION_MODEL."',
    '".$Last_Insert_Id."'
)";

mysqli_query($conn, $INSERT_TO_TRANSACTION_TABLE2);



$INSERT_TO_TRANSACTION_TABLE3="INSERT INTO n_payments(
    payment_mode,
    the_amount,
    payment_date,
    payment_time,
    posted_by,
    for_which_table,
    transaction_type,
    transaction_model,
    my_foreign_key
) VALUES(
    '".$PAYMENT_MODE_THREE."',
    '".$THE_AMOUNT_THREE."',
    '".$my_date."',
    '".$my_time."',
    '".$pick_user_name."',
    '".$THE_TABLE_IS."',
    '".$PAYMENT_MODE_THREE."',
    '".$THE_TRANSACTION_MODEL."',
    '".$Last_Insert_Id."'
)";

mysqli_query($conn, $INSERT_TO_TRANSACTION_TABLE3);


  









mysqli_close($conn);

?>

