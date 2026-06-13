<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$output="";
$output2="";
$output3="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 

$select_query = "SELECT * FROM sales WHERE my_date BETWEEN '$START_DATE' AND '$STOP_DATE' ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "No Sales Yet";
 }else{

 while($row = mysqli_fetch_array($result)){  
                                
               $output .= '  

                    <tr> 
                         
                          <td style="font-weight:bolder;">' . $row["id"] . '</td>
                          <td style="font-weight:bolder;">' . $row["payment_mode"] . '</td>
                          <td style="font-weight:bolder;">' . $row["receipt_total"] . '</td>
                           <td style="font-weight:bolder;">' . $row["served_by"] . '</td>
                          <td><input type="button" name="edit" value="Products" id="'.$row["id"] .'" class="btn btn-sm btn-dark more_details" /></td>
                          <td style="display:none;"><input type="button" name="edit" value="Reprint" id="'.$row["id"] .'" class="btn btn-sm btn-info reprint" /></td>
                          <td><input type="button" name="edit" value="Reverse" id="'.$row["id"] .'" class="btn btn-sm btn-danger remove_sales" /></td> 

                           
                          
                          
                     </tr>  
                ';  
           } 




           echo $output; 

           //$myarray['patients'] = $output;
          
         //  echo ($output2);

}








//closing the connection
mysqli_close($conn);

?>








