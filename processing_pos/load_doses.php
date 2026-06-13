<?php

session_start();
require("../db_conn/db.php");

$MY_PRIMARY_KEY=$_POST['the_id'];
$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 

$select_query = "SELECT * FROM sales_item WHERE purchase_id='".$MY_PRIMARY_KEY."'  ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "<marquee width='300%' direction='right' height='100px'><h4><b>No Reports Yet</b></h4></marquee>";
 }else{

 while($row = mysqli_fetch_array($result)){  
                                
               $output .= '  

                    <tr> 
                         
                          <td style="font-weight:bolder;">' . $row["product_name"] . '</td>
                          <td style="font-weight:bolder;">' . $row["selling_price"] . '</td>
                          <td style="font-weight:bolder;">' . $row["qty"] . '</td> 
                          <td style="font-weight:bolder;">' . number_format($row["total"],2) . '</td> 
                          <td style="display:none"><input type="button" name="edit" value="Remove" id="'.$row["id"] .'" class="btn btn-sm btn-dark more_details" /></td> 

                           
                          
                          
                     </tr>  
                ';  
           } 

           //echo $output; 

           //$myarray['patients'] = $output;
          
           echo ($output);

}


//closing the connection
mysqli_close($conn);

?>








