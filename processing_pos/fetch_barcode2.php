<?php

include("../db_conn/db.php");

	if(isset($_POST["the_bar_code"]))  
 {  
      $query = "SELECT * FROM product2 WHERE bar_code = '".$_POST["the_bar_code"]."' AND quantity>0 ";  
      $result = mysqli_query($conn, $query);  
      $row = mysqli_fetch_array($result);  
      $product_name=$row["product_name"];
      $price_retail=$row["price_retail"];
      $price_cost=$row["price_cost"];
      $quantity=$row["quantity"];
      $last_price=$row["last_price"];
      $bar_code=$row["bar_code"];
       $id=$row["id"];
      
      $salaries = array(
      					"product_name" => $product_name,
      					"price_retail" => $price_retail,
      					"price_cost" => $price_cost,
      					"quantity" => $quantity,
      					"last_price" => $last_price, 
      					"bar_code" => $bar_code,
      					"id" => $id, 

      				);
    
      echo json_encode($salaries);  
 }  



?>