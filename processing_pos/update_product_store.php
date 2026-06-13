<?php
include("../db_conn/db.php");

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

//$Added_qty=$_POST['add_quantity'];
//$Total_qty=$Quantity + $Added_qty;


$query="UPDATE store SET product_name='$Name', description='$Description',price_retail='$Retailprice',price_cost='$Costprice',last_price='$Last_Price',quantity='$Quantity' WHERE id='$Id'";




if (mysqli_query($conn, $query)) {
	echo "1";
}else {
      echo "Error updating record: " . mysqli_error($conn);
   }
   mysqli_close($conn);


?>