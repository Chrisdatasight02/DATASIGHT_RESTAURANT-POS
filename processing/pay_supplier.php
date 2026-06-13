<?php

include("../db_conn/db.php");

  if(isset($_POST["employee_id"]))  
 {  
      $query = "SELECT * FROM sales_suppliers WHERE id = '".$_POST["employee_id"]."'";  
      $result = mysqli_query($conn, $query);  
      $row = mysqli_fetch_array($result);  
      echo json_encode($row);  
 }  



?>