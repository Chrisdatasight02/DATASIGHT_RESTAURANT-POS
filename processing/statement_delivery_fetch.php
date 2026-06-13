<?php

include("../db_conn/db.php");

$y=$_POST["client_id"];
$v=47;
    $output = '';
   
     $deliveryy="Delivery";
                $query = "SELECT * FROM sales_item WHERE purchase_id='$y' AND mode_of_payment='$deliveryy'";
   

    $result = mysqli_query($conn,$query);

//echo $result;
while($row=mysqli_fetch_array($result) ){

      $output .= ' 
                
                
                <tr>  
                    <td>'.$row["product_name"].'</td>
                  <td>'.$row["selling_price"].'</td>  
                  <td>'.$row["qty"].'</td>
                  <td>'.$row["total"].'</td>
                  
                      
                </tr>  
                 
               
           ';
    }

          echo $output; 

//}





   



?>