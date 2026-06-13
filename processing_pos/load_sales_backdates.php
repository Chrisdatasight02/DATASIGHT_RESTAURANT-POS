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

$select_query = "SELECT my_date,payment_mode,purchase_id AS the_purchase_id, COUNT(*) AS purchase_id FROM sales_item WHERE  back_dated ='".$IS_BACK_DATED."' GROUP BY purchase_id ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "No Backdates Yet";
 }else{

          

 while($row = mysqli_fetch_array($result)){  

      $output .= '  
                        <b style="font-weight:bolder;color:red;">Receipt Number '.$row['the_purchase_id'].'( '.$row['payment_mode'].') '.$row['my_date'].' </b>
                        <input type="button" name="edit" value="Authorise" id="'.$row["the_purchase_id"] .'" class="btn btn-sm btn-dark authorise" />&nbsp;
                         <input type="button" name="edit" value="Delete" id="'.$row["the_purchase_id"] .'" class="btn btn-sm btn-danger delete_backdate" />
    
           '; 

          $output .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Name</td>
                          <td style="font-weight:bolder;">BP</td>
                          <td style="font-weight:bolder;">SP</td>
                          <td style="font-weight:bolder;">QTY</td>
                           <td style="font-weight:bolder;">TOTAL</td>
                           <td style="font-weight:bolder;">COST PRICE</td>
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


           $GETTING_RECORDS_TOTALS="SELECT payment_mode,SUM(buying_price) AS total_buying_price, SUM(selling_price) AS total_selling_price,SUM(total) AS the_totals,SUM(cost_price_total) AS my_cost_price_total FROM sales_item WHERE purchase_id='".$row['the_purchase_id']."' ";
           $result_totals = mysqli_query($conn, $GETTING_RECORDS_TOTALS);
           $row_totals = mysqli_fetch_array($result_totals);
           $profit_margin=(float)$row_totals["the_totals"] - (float)$row_totals["my_cost_price_total"];
           $my_computations=$row_totals["total_selling_price"] - $row_totals["total_buying_price"];
           

             $output .= '  

                    <tr style="font-weight:bolder;background-color:black;color:white;"> 
                         
                         <td style="font-weight:bolder;background-color:black;color:white;">Totals</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["total_buying_price"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["total_selling_price"]) . '</td>
                         <td style="font-weight:bolder;"></td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["the_totals"]) . '</td>
                         <td style="font-weight:bolder;">' . number_format($row_totals["my_cost_price_total"]) . '</td>
                          
                         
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


















 


//closing the connection
mysqli_close($conn);

?>








