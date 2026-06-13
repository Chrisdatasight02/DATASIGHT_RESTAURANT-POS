<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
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
                                    


 $MY_PAYMENT_MODE_ONE="LIPA MDOGO";
  $MY_PAYMENT_MODE_TWO="DELIVERY";
  $IS_BACK_DATED="NO";

$select_query = "SELECT payment_mode,purchase_id AS the_purchase_id, COUNT(*) AS purchase_id FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND payment_mode !='".$MY_PAYMENT_MODE_ONE."' AND payment_mode !='".$MY_PAYMENT_MODE_TWO."' AND back_dated ='".$IS_BACK_DATED."' GROUP BY purchase_id ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "No Sales Yet";
 }else{


   // $PICK_PAYMENT_MODE= $row['payment_mode'];
   // if ($PICK_PAYMENT_MODE!=="DELIVERY" || $PICK_PAYMENT_MODE==!"LIPA MDOGO") {
       
  


 while($row = mysqli_fetch_array($result)){  

      $output .= '  
                        <p style="font-weight:bolder;color:red;">Receipt Number '.$row['the_purchase_id'].'( '.$row['payment_mode'].' )</p>
    
           '; 

          $output .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Name</td>
                          <td style="font-weight:bolder;">BP</td>
                          <td style="font-weight:bolder;">SP</td>
                          <td style="font-weight:bolder;">QTY</td>
                           <td style="font-weight:bolder;">TOTAL</td>
                            <td style="font-weight:bolder;">COST</td>
                     </tr> 
                ';     
    $MY_ID=$row['the_purchase_id'];
    $GETTING_RECORDS="SELECT * FROM sales_item WHERE purchase_id='".$row['the_purchase_id']."' ";
    $result2 = mysqli_query($conn, $GETTING_RECORDS);
    while($row2 = mysqli_fetch_array($result2)){ 
                                
               $output .= '  
                    
                  

                    <tr> 
                         
                          <td style="font-weight:bolder;">' . $row2["product_name"] . '</td>
                          <td style="font-weight:bolder;">' . number_format($row2["buying_price"]) . '</td>
                          <td style="font-weight:bolder;">' . number_format($row2["selling_price"]) . '</td>
                          <td style="font-weight:bolder;">' . $row2["qty"]  . '</td>
                           <td style="font-weight:bolder;">' . number_format($row2["total"]) . '</td>
                            <td style="font-weight:bolder;">' . number_format($row2["cost_price_total"]) . '</td>
                          <td style="display:none;"><input type="button" name="edit" value="Products" id="'.$row2["id"] .'" class="btn btn-sm btn-dark more_details" /></td>
                         

                           
                          
                          
                     </tr> 

                ';  
           } 


           $GETTING_RECORDS_TOTALS="SELECT payment_mode,SUM(buying_price) AS total_buying_price, SUM(selling_price) AS total_selling_price,SUM(total) AS the_totals ,SUM(cost_price_total) AS my_tot_cost_pr FROM sales_item WHERE purchase_id='".$row['the_purchase_id']."' ";
           $result_totals = mysqli_query($conn, $GETTING_RECORDS_TOTALS);
           $row_totals = mysqli_fetch_array($result_totals);
           $profit_margin=(float)$row_totals["the_totals"] - (float)$row_totals["my_tot_cost_pr"];
           $my_computations=$row_totals["total_selling_price"] - $row_totals["total_buying_price"];
           

             $output .= '  

                    <tr style="font-weight:bolder;background-color:black;color:white;"> 
                         
                         <td style="font-weight:bolder;background-color:black;color:white;">Totals</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["total_buying_price"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["total_selling_price"]) . '</td>
                         <td style="font-weight:bolder;"></td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["the_totals"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["my_tot_cost_pr"]) . '</td>
                          
                         
                     </tr>
                      <tr style="font-weight:bolder;background-color:black;color:white;"> 
                         
                         <td style="font-weight:bolder;">Profit Margin</td>
                         <td style="font-weight:bolder;">' . number_format($profit_margin) . '</td>
                         
                          
                         
                     </tr> 
                      
                ';
                  //GETTING PAYMENT METHODS
          $GET_PAYMENTS="SELECT * FROM n_payments WHERE my_foreign_key='".$MY_ID."' ";
           $result_payments = mysqli_query($conn, $GET_PAYMENTS);
           // $row_payments = mysqli_fetch_array($result_payments);
           while($row_payments = mysqli_fetch_array($result_payments)){ 
           $isPaid = ($row_payments["reconciliation_done"] === "YES") ? 'disabled' : '';

             $row_payments["payment_mode"];
             $output .= '  

                       <tr> 
                         <td style="font-weight:bolder;">' . $row_payments["payment_mode"] . ' - ' . number_format($row_payments["the_amount"]) . '</td>
                         <td><input type="button" name="edit" value="Recon" id="'.$row_payments["id"] .'" class="btn btn-sm btn-dark do_recon" '.$isPaid.'/></td>
                          <td style="font-weight:bolder;">Recon done? ' . $row_payments["reconciliation_done"]. '</td>
                        
                          
                         
                     </tr>  

                    
                ';

       }



 $output .= '  

                    
                     <br><br>
                 
                    
                ';



}

 



           echo $output; 

 

}

















//FOR DELIVERIES AND LIPA MDOGO

 // echo $select_query2 = "SELECT payment_mode,purchase_id AS the_purchase_id2, COUNT(*) AS purchase_id FROM sales_item WHERE my_date BETWEEN '".$START_DATE."'  AND '".$STOP_DATE."' AND back_dated ='".$IS_BACK_DATED."' AND payment_mode ='".$MY_PAYMENT_MODE_ONE."' || payment_mode ='".$MY_PAYMENT_MODE_TWO."'  GROUP BY purchase_id ORDER BY id ASC "; 

$IS_BACK_DATED="NO";

 $select_query2 = "SELECT payment_mode, purchase_id AS the_purchase_id2, COUNT(*) AS purchase_id3 
FROM sales_item 
WHERE my_date BETWEEN '".$START_DATE."'  AND '".$STOP_DATE."'
AND back_dated ='".$IS_BACK_DATED."'
AND back_dated = 'NO' 
AND (payment_mode = 'LIPA MDOGO' OR payment_mode = 'DELIVERY') 
GROUP BY purchase_id 
ORDER BY id ASC;
 ";


 
$result2 = mysqli_query($conn, $select_query2); 

if($result2->num_rows === 0){
   echo "No Lipa mdogo/Delivery Yet";
 }else{

          

 while($row3 = mysqli_fetch_array($result2)){  

      $output2 .= '  
                        <p style="font-weight:bolder;color:red;">Receipt Number '.$row3['the_purchase_id2'].' ( '.$row3['payment_mode'].' )</p>
    
           '; 

          $output2 .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Name</td>
                          <td style="font-weight:bolder;">BP</td>
                          <td style="font-weight:bolder;">SP</td>
                          <td style="font-weight:bolder;">QTY</td>
                           <td style="font-weight:bolder;">TOTAL</td>
                           <td style="font-weight:bolder;">COST</td>
                     </tr> 
                ';     
    $MY_ID=$row3['the_purchase_id2'];
    $GETTING_RECORDS2="SELECT * FROM sales_item WHERE purchase_id='".$row3['the_purchase_id2']."' ";
    $result23 = mysqli_query($conn, $GETTING_RECORDS2);
    while($row4 = mysqli_fetch_array($result23)){ 
                                
               $output2 .= '  
                    
                  

                    <tr> 
                         
                          <td style="font-weight:bolder;">' . $row4["product_name"] . '</td>
                          <td style="font-weight:bolder;">' . number_format($row4["buying_price"]) . '</td>
                          <td style="font-weight:bolder;">' . number_format($row4["selling_price"]) . '</td>
                          <td style="font-weight:bolder;">' . $row4["qty"]  . '</td>
                           <td style="font-weight:bolder;">' . number_format($row4["total"]) . '</td>
                            <td style="font-weight:bolder;">' . number_format($row4["cost_price_total"]) . '</td>
                          <td style="display:none;"><input type="button" name="edit" value="Products" id="'.$row4["id"] .'" class="btn btn-sm btn-dark more_details" /></td>
                         

                           
                          
                          
                     </tr> 

                ';  
           } 



          


           $GETTING_RECORDS_TOTALS3="SELECT transaction_model,client_name,payment_mode,SUM(buying_price) AS total_buying_price2, SUM(selling_price) AS total_selling_price2,SUM(total) AS the_totals2,SUM(cost_price_total) AS my_tot_cost_pr2 FROM sales_item WHERE purchase_id='".$row3['the_purchase_id2']."' ";
           $result_totals3 = mysqli_query($conn, $GETTING_RECORDS_TOTALS3);
           $row_totals3 = mysqli_fetch_array($result_totals3);
           $profit_margin2=(float)$row_totals3["the_totals2"] - (float)$row_totals3["my_tot_cost_pr2"];
           $my_computations=$row_totals3["total_selling_price2"] - $row_totals3["total_buying_price2"];
           $MY_CLIENT_NAME=$row_totals3["client_name"];
           $MY_TRANSACTION_MODEL=$row_totals3["transaction_model"];
           

             $output2 .= '  

                    <tr style="font-weight:bolder;background-color:black;color:white;"> 
                         
                         <td style="font-weight:bolder;background-color:black;color:white;">Totals</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals3["total_buying_price2"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals3["total_selling_price2"]) . '</td>
                         <td style="font-weight:bolder;"></td>
                         <td style="font-weight:bolder;">' . number_format($row_totals3["the_totals2"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals3["my_tot_cost_pr2"]) . '</td>
                          
                         
                     </tr>
                      <tr style="font-weight:bolder;background-color:black;color:white;"> 
                         
                         <td style="font-weight:bolder;">Profit Margin</td>
                         <td style="font-weight:bolder;">' . number_format($profit_margin2) . '</td>
                         
                          
                         
                     </tr> 
                      <br><br><br>
                ';
      



}

 



           echo $output2; 

 

}



     










//closing the connection
mysqli_close($conn);

?>








