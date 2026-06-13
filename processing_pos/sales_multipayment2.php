<?php
session_start();
include("../db_conn/db.php");



$PAYMENT_MODE=$_POST['payment_mode'];
$Total=$_POST['totals'];
$CASH=$_POST['cash'];
$MPESA_TRUE=$_POST['mpesa_true'];
$MPESA=$_POST['mpesa'];
$MPESA_MODE=$_POST['mpesa_mode'];//IMPORTANT
$MY_BILL_STATUS="PAID";
$pick_user_name=$_SESSION['userName'];

date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME


$KEVO="**";


        //GET THE LAST SHIFT ID
         $get_last_id="SELECT id FROM shifts_tracking ORDER BY id DESC LIMIT 1";
 $the_shift_last_id=mysqli_query($conn,$get_last_id);
$fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
$my_shift_id=$fetched_shift_id['id'];



$query_one="INSERT INTO sales_multi_payment(my_date,my_time,bill_status,served_by,payment_mode,receipt_total,cash,mpesa,shift_number) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$PAYMENT_MODE','$Total','$CASH','$MPESA','$my_shift_id') ";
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

      
        
        $query = "INSERT INTO sales_item_multi_payment (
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
        status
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
         '$KEVO'
        
          ) ";
        if (mysqli_query($conn, $query)) {

//echo "inserted";
        } else {
           echo mysqli_error($conn);

        }

    }









   



$PATIENT_NO="NONE";


  //stock tracking
 






}



        $query_mode="INSERT INTO multi_payment_transactions(cash,mpesa_paid,other_payments,which_bank,transaction_date,transaction_time,posted_by,purchase_id) VALUES('$CASH','$MPESA_TRUE','$MPESA','$MPESA_MODE','$my_date','$my_time','$pick_user_name','$Last_Insert_Id') ";
if(mysqli_query($conn, $query_mode)){

}else{
    echo mysqli_error($conn);
}


mysqli_close($conn);

?>

