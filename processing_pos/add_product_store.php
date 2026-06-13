<?php


include("../db_conn/db.php");


    $ProductName=$_POST['productName'];
	$Description="N/A";
	$PriceRetail=$_POST['retailPrice'];
	$PriceCost=$_POST['costPrice'];
    $Quantity=$_POST['quantity'];
   // $Quantity=0;
	$LastPrice=$_POST['last_price'];


$query="INSERT INTO store (product_name,description,price_retail,price_cost,quantity,last_price) VALUES('$ProductName','$Description','$PriceRetail','$PriceCost','$Quantity','$LastPrice') ";

if(mysqli_query($conn, $query)){
    echo "1";
}else{
    echo mysqli_error($conn);
}

mysqli_close($conn);

?>