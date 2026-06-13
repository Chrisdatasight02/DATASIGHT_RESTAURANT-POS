<?php
include("../db_conn/db_connect_PDO.php");
//fetch.php;

if(isset($_GET["term"]))
{
// 	$connect = new PDO("mysql:host=localhost; dbname=kevsoft_pos", "root", "");

	$query = "
	SELECT * FROM product2 
	WHERE product_name LIKE '%".$_GET["term"]."%' AND quantity>0
	ORDER BY product_name ASC
	";

	$statement = $connect->prepare($query);

	$statement->execute();

	$result = $statement->fetchAll();

	$total_row = $statement->rowCount();

	$output = array();
	if($total_row > 0)
	{
		foreach($result as $row)
		{
			$temp_array = array();
			$temp_array['value'] = $row['product_name'];
			$temp_array['value2'] = $row['id'];
			$temp_array['value3'] = $row['price_retail'];
			$temp_array['value4'] = $row['price_cost'];
			$temp_array['value5'] = $row['quantity'];
			$temp_array['value6'] = $row['last_price'];
			$temp_array['value7'] = $row['description'];
			$temp_array['value8'] = $row['price_retail'];
			$temp_array['value9'] = $row['vat'];
			$output[] = $temp_array;
		}
	}
	else
	{
		$output['value'] = '';
		$output['label'] = 'No Record Found';
	}

	echo json_encode($output);
}

?>