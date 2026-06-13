<?php
include("../db_conn/db.php");


$TRANSACTION_ID=$_POST['transaction_id'];


$query="SELECT * FROM sales_item_multi_payment WHERE purchase_id='".$TRANSACTION_ID."'";
$the_results=mysqli_query($conn,$query);
while($my_results=mysqli_fetch_assoc($the_results)){
	$THE_PRIMARY_KEY=$my_results['product_primary_key'];
	$THE_QTY=$my_results['qty'];


	$quert_two="SELECT * FROM product WHERE id='".$THE_PRIMARY_KEY."'";
	$the_results_two=mysqli_query($conn,$quert_two);
	while ($my_results_two=mysqli_fetch_assoc($the_results_two)) {
		$available_qty=$my_results_two['quantity'];
		$the_id=$my_results_two['id'];

		$replaced_qty=$available_qty + $THE_QTY;
		$query_three="UPDATE product SET quantity='".$replaced_qty."' WHERE id='".$THE_PRIMARY_KEY."'";
		mysqli_query($conn,$query_three);
	}
}

$deleting="DELETE FROM  sales_multi_payment WHERE id='".$TRANSACTION_ID."'";
mysqli_query($conn,$deleting);

$deleting_two="DELETE FROM sales_item_multi_payment WHERE purchase_id='".$TRANSACTION_ID."'";
mysqli_query($conn,$deleting_two);


//REMOVING THE TRANSACTION AMOUNTS
 $deleting_three="DELETE FROM multi_payment_transactions WHERE purchase_id='".$TRANSACTION_ID."'";
 mysqli_query($conn,$deleting_three);

     mysqli_close($conn);


?>