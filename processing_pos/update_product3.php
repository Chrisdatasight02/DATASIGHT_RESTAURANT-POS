<?php
include("../db_conn/db.php");

//include("../db_conn/db2.php");

session_start();
if (! isset($_SESSION['userNameId'])){
    header("Location: login/index.php");
}


$Id=$_POST['Product_id'];
$Name=$_POST['productName'];
$Description=$_POST['productdescription'];
$Costprice=$_POST['costPrice'];
$Retailprice=$_POST['retailPrice'];
$Quantity=$_POST['quantity'];
$Last_Price=$_POST['last_price'];
$barcode=$_POST['barcode'];
$supplier=$_POST['supplier'];
 $productdescription=$_POST['productdescription'];

//$Added_qty=$_POST['add_quantity'];
//$Total_qty=$Quantity + $Added_qty;

//   $CHECK_IF_PRODUCTS_EXISTS="SELECT product_name FROM product WHERE product_name='".$Name."' ";
//     $checking=mysqli_query($conn,$CHECK_IF_PRODUCTS_EXISTS);
//     if (mysqli_num_rows($checking)>0) {
//         //echo "Data available";
//         echo "0";
//     }else{


$query="UPDATE product3 SET product_name='$Name', description='$Description',price_retail='$Retailprice',price_cost='$Costprice',last_price='$Last_Price',quantity='$Quantity', bar_code='$barcode',supplier='$supplier' WHERE id='$Id'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }



//}








   mysqli_close($conn);


?>