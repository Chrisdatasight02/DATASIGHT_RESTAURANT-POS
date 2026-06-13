<?php

session_start();
require("../db_conn/db.php");


$output="";
$output2="";
$output3="";
$output4="";
$output5="";
$output6="";
$MY_ID="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    



  $IS_BACK_DATED="YES";

$select_query = "SELECT payment_date,posted_by,the_amount,payment_mode AS the_purchase_id, COUNT(*) AS purchase_id FROM n_payments  GROUP BY payment_mode ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "No Un-reconciled Yet";
 }else{

         $output .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Transaction</td>
                          <td style="font-weight:bolder;">Amount</td>
                          <td style="font-weight:bolder;">Date</td>
                          <td style="font-weight:bolder;display:none;">Posted By</td>
                           <td style="font-weight:bolder;">Action</td>
                           <td style="font-weight:bolder;">Action</td>
                     </tr> 
                ';    

 while($row = mysqli_fetch_array($result)){  

     

             
    $MY_ID=$row['the_purchase_id'];
    $GETTING_RECORDS="SELECT * FROM n_payments WHERE payment_mode='".$row['the_purchase_id']."' ";
    $result2 = mysqli_query($conn, $GETTING_RECORDS);
    while($row2 = mysqli_fetch_array($result2)){ 
     $isPaid = ($row2["reconciliation_done"] === "YES") ? 'disabled' : '';


                                
               $output .= '  
                    
                  

                    <tr> 
                         
                          <td style="font-weight:bolder;">' . $row2["payment_mode"] . '</td>
                          <td style="font-weight:bolder;">' . number_format($row2["the_amount"]) . '</td>
                          <td style="font-weight:bolder;">' . $row2["payment_date"]. '</td>
                          <td style="font-weight:bolder;display:none;">' . $row2["posted_by"]  . '</td>
                          <td><input type="button" name="edit" value="Recon" id="'.$row2["id"] .'" class="btn btn-sm btn-dark do_recon" '.$isPaid.'/></td>
                          <td style="font-weight:bolder;">Recon done? ' . $row2["reconciliation_done"]. '</td>
                         

                           
                          
                          
                     </tr> 

                ';  
           } 


        



 $output .= '  

                    
                     <br><br>
                 
                    
                ';



}

 



           echo $output; 

 

}


















 


//closing the connection
mysqli_close($conn);

?>








