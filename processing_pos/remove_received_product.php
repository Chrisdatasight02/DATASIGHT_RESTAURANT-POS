<?php


include("../db_conn/db.php");


    $PRODUCT_ID=$_POST['product_id'];
    $MY_PRIMARY_KEY=$_POST['my_primary_key'];
	date_default_timezone_set('Africa/Nairobi'
);
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME
	
$Query_deduct_total="SELECT * FROM sales_receive WHERE id='".$MY_PRIMARY_KEY."' ";
$get_primary_key=mysqli_query($conn,$Query_deduct_total);
$get_the_id=mysqli_fetch_assoc($get_primary_key);
$total_one=$get_the_id['receipt_total'];


$Query_deduct_total_two="SELECT * FROM sales_item_receive WHERE id='".$PRODUCT_ID."' ";
$get_primary_key_two=mysqli_query($conn,$Query_deduct_total_two);
$get_the_id_two=mysqli_fetch_assoc($get_primary_key_two);
$total_two=$get_the_id_two['total'];

$FINAL_BILL=$total_one - $total_two;

$updating="UPDATE sales_receive SET receipt_total='".$FINAL_BILL."' WHERE id='".$MY_PRIMARY_KEY."' ";
mysqli_query($conn,$updating);

$query="DELETE FROM sales_item_receive WHERE id='".$PRODUCT_ID."' ";

if(mysqli_query($conn, $query)){
    //echo $z;
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>