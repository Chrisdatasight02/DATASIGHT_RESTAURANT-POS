<?php
session_start();
include("../db_conn/db.php");



$PAYMENT_MODE=$_POST['payment_mode'];
$Total=$_POST['totals'];
$AMOUNT_TENDERED=$_POST['amount_tendered'];
$CHANGE_GIVEN=$_POST['change_given'];
$MY_BILL_STATUS="PAID";
$pick_user_name=$_SESSION['userName'];


$KEVO="**";

date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME


        //GET THE LAST SHIFT ID
         $get_last_id="SELECT id FROM shifts_tracking ORDER BY id DESC LIMIT 1";
 $the_shift_last_id=mysqli_query($conn,$get_last_id);
$fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
$my_shift_id=$fetched_shift_id['id'];
 mysqli_free_result($the_shift_last_id);



 //CHECK IF THE TRANSACTION IS CASH OR MPESA ,IF NOT INSERT TO OTHER TABLES
 if ($PAYMENT_MODE !=="CASH" && $PAYMENT_MODE !=="MPESA") {


    $query_one="INSERT INTO sales_direct (my_date,my_time,bill_status,served_by,payment_mode,receipt_total,amount_tendered,change_given,shift_number) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$PAYMENT_MODE','$Total','$AMOUNT_TENDERED','$CHANGE_GIVEN','$my_shift_id') ";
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

      
        
        $query = "INSERT INTO sales_item_direct (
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


    //  $SELECTING_STOCK="SELECT * FROM product WHERE id='".$db_stock_id."' " ;
    //    $the_product=mysqli_query($conn,$SELECTING_STOCK);
    //    if ($product_row=mysqli_fetch_assoc($the_product)) {
    //       $REAL_QTY=$product_row['quantity'];
    //       mysqli_free_result($the_product);
          
    //    }


    // //STOCK DEDUCTION AFTER SELLING
    // $final_quantity=(float)$REAL_QTY - (float)$qty;
    // $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    // if (mysqli_query($conn, $query5)) {

    // }else {
    //     echo "Error updating record: " . mysqli_error($conn);
    // }



$PATIENT_NO="NONE";


  // //stock tracking
  //        $query_tracking = "INSERT INTO sales_item_stock_tracking  (
  //       product_name,
  //       purchase_id,
  //       selling_price,
  //       qty,
  //       total,
  //       buying_price,
  //       cost_price_total,
  //       vat_total,
  //       vat_rate,
  //       sold_by,
  //       product_primary_key,
  //       my_date,
  //       custom_time,
  //       patient_number,
  //       bill_status,
  //       initial_qty,
  //       qty_sold,
  //       balance_after_selling
  //        ) VALUES(
  //        '$Product_Name',
  //        '$Last_Insert_Id',
  //        '$selling_price',
  //        '$qty','$total',
  //        '$db_stock_buying_price',
  //        '$my_tot',
  //        '$Total_Vat',
  //        '$Vat_Rate',
  //        '$pick_user_name',
  //        '$db_stock_id',
  //        '$my_date',
  //        '$my_time',
  //        '$PATIENT_NO',
  //        '$MY_BILL_STATUS',
  //        '$REAL_QTY',
  //        '$qty',
  //        '$final_quantity'

  //         ) ";
  //          if (mysqli_query($conn, $query_tracking)) {


  //       } else {
  //          echo mysqli_error($conn);

  //       }



} 


        $TEMP_CASH=0;
        $query_mode2="INSERT INTO multi_payment_transactions(cash,other_payments,which_bank,transaction_date,transaction_time,posted_by,purchase_id) VALUES('$TEMP_CASH','$Total','$PAYMENT_MODE','$my_date','$my_time','$pick_user_name','$Last_Insert_Id') ";
if(mysqli_query($conn, $query_mode2)){

}else{
    echo mysqli_error($conn);
}
     die();


 }else{



$query_one="INSERT INTO sales (my_date,my_time,bill_status,served_by,payment_mode,receipt_total,amount_tendered,change_given,shift_number) VALUES('$my_date','$my_time','$MY_BILL_STATUS','$pick_user_name','$PAYMENT_MODE','$Total','$AMOUNT_TENDERED','$CHANGE_GIVEN','$my_shift_id') ";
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


    //  $SELECTING_STOCK="SELECT * FROM product WHERE id='".$db_stock_id."' " ;
    //    $the_product=mysqli_query($conn,$SELECTING_STOCK);
    //    if ($product_row=mysqli_fetch_assoc($the_product)) {
    //       $REAL_QTY=$product_row['quantity'];
    //       mysqli_free_result($the_product);
          
    //    }


    // //STOCK DEDUCTION AFTER SELLING
    // $final_quantity=(float)$REAL_QTY - (float)$qty;
    // $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    // if (mysqli_query($conn, $query5)) {

    // }else {
    //     echo "Error updating record: " . mysqli_error($conn);
    // }



$PATIENT_NO="NONE";


  //stock tracking
        //  $query_tracking = "INSERT INTO sales_item_stock_tracking  (
        // product_name,
        // purchase_id,
        // selling_price,
        // qty,
        // total,
        // buying_price,
        // cost_price_total,
        // vat_total,
        // vat_rate,
        // sold_by,
        // product_primary_key,
        // my_date,
        // custom_time,
        // patient_number,
        // bill_status,
        // initial_qty,
        // qty_sold,
        // balance_after_selling
        //  ) VALUES(
        //  '$Product_Name',
        //  '$Last_Insert_Id',
        //  '$selling_price',
        //  '$qty','$total',
        //  '$db_stock_buying_price',
        //  '$my_tot',
        //  '$Total_Vat',
        //  '$Vat_Rate',
        //  '$pick_user_name',
        //  '$db_stock_id',
        //  '$my_date',
        //  '$my_time',
        //  '$PATIENT_NO',
        //  '$MY_BILL_STATUS',
        //  '$REAL_QTY',
        //  '$qty',
        //  '$final_quantity'

        //   ) ";
        //    if (mysqli_query($conn, $query_tracking)) {


        // } else {
        //    echo mysqli_error($conn);

        // }



}



}





















mysqli_close($conn);

?>

