<?php

session_start();
include("../db_conn/db.php");


$MY_CKECKS=$_SESSION['userRole'];
$USER_NAME=$_SESSION['userName'];


    $ProductName=$_POST['productName'];
    $Description="N/A";
    $PriceRetail=$_POST['retailPrice'];
    $PriceCost=$_POST['costPrice'];
    $barcode=$_POST['barcode'];
    $Quantity=$_POST['quantity'];
    $LastPrice=$_POST['last_price'];
    $Supplier=$_POST['supplier'];
    $productdescription=$_POST['productdescription'];

    $category = $_POST['category'] ?? '';
$new_category = trim($_POST['new_category_name'] ?? '');

// Use the new category if it's filled, otherwise use the selected one
if ($category === '__add_new__' && !empty($new_category)) {
    $final_category = $new_category;
} else {
    $final_category = $category;
}


    $CHECK_IF_PRODUCTS_EXISTS="SELECT product_name FROM product WHERE product_name='".$ProductName."' ";
    $checking=mysqli_query($conn,$CHECK_IF_PRODUCTS_EXISTS);
    if (mysqli_num_rows($checking)>0) {
        //echo "Data available";
        echo "0";
    }else{


$query = "INSERT INTO product (
    product_name, description, price_retail, price_cost, quantity, last_price,
    bar_code, supplier, category
) VALUES (
    '$ProductName', '$productdescription', '$PriceRetail', '$PriceCost',
    '$Quantity', '$LastPrice', '$barcode', '$Supplier', '$final_category'
)";


if(mysqli_query($conn, $query)){
    echo "1";
}else{
    echo mysqli_error($conn);
}

      
 date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME     
   $po=999999;   
  $query55="INSERT INTO customers (name,contact,my_date,posted_by) VALUES('$Supplier','$po','$custom_date','$USER_NAME') ";

if(mysqli_query($conn, $query55)){
  //  echo "Inserted Successfully";
}else{
    echo mysqli_error($conn);
}    
      
      
      

}




mysqli_close($conn);

?>