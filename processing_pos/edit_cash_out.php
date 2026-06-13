<?php

include("../db_conn/db.php");

	if(isset($_POST["expense_id"]))  
 {  
      $query = "SELECT * FROM cash_out WHERE id = '".$_POST["expense_id"]."'";  
      $result = mysqli_query($conn, $query);  
      $row = mysqli_fetch_array($result);  
      echo json_encode($row);  
 }  



?>