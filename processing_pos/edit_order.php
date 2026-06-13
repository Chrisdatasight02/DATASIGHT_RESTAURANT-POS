<?php

include("../db_conn/db.php");

	if(isset($_POST["supplier_id"]))  
 {  
      $query = "SELECT * FROM orders WHERE id = '".$_POST["supplier_id"]."'";  
      $result = mysqli_query($conn, $query);  
      $row = mysqli_fetch_array($result);  
      echo json_encode($row);  
 }  



?>