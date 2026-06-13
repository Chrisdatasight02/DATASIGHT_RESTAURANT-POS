<?php

include("../db_conn/db.php");

if(isset($_POST["the_client_name"]))
{
    $output = '';
  
$MY_MODEL="LIPA MDOGO";
 $query1 = "SELECT SUM(the_amount) AS the_amount1 FROM n_payments WHERE client_name= '".$_POST["the_client_name"]."' AND transaction_model='".$MY_MODEL."' ";

    $result1 = mysqli_query($conn, $query1);
    $row_payments1 = mysqli_fetch_array($result1);
    $MY_TOTAL_PAID=$row_payments1["the_amount1"];
                        


 // $MY_TOTAL_PAID=(float)$row_payments["paid_amount"];
                                  


 $query2 = "SELECT SUM(total) AS the_amount2 FROM sales_item WHERE client_name= '".$_POST["the_client_name"]."' AND payment_mode='".$MY_MODEL."' ";

    $result2 = mysqli_query($conn, $query2); 
      $row_payments2 = mysqli_fetch_array($result2);
    $MY_TOTAL_DELIVERED=$row_payments2["the_amount2"];
    

  //CALCULATE TOTAL DELIVERED AND TOTAL PAID
 $IS_OVER_PAYMENT=(float)$MY_TOTAL_DELIVERED - (float)$MY_TOTAL_PAID ; 
 $MY_TEMP_VARIABLE="";

 if ($IS_OVER_PAYMENT <0) {
        $MY_TEMP_VARIABLE="OVER PAYMENT OF Ksh ".number_format($IS_OVER_PAYMENT);
    }else{
        $MY_TEMP_VARIABLE="BALANCE OF Ksh ".number_format($IS_OVER_PAYMENT);
    }   




    $query = "SELECT * FROM n_payments WHERE client_name= '".$_POST["the_client_name"]."' AND transaction_model='".$MY_MODEL."' ";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-small">  
           <table class="table table-bordered ">
           <thead >
             
             <td><b>Amount</b></td>
             <td><b>Mode</b></td>
             <td><b>Date</b></td>
             <td><b>Paid by</b></td>
             
             
           </thead>
           
           
           ';


   

    if (mysqli_num_rows($result) <1) {
  echo "<b style='color:red'>No Payments Received Yet</b>";
}


    while($row = mysqli_fetch_array($result))
    {



        $output .= ' 
                
                
                <tr>  
                    
                     <td width="40%">'.number_format($row["the_amount"]).'</td>  
                   <td width="40%">'.$row["transaction_type"].'</td>
                     <td width="40%">'.$row["payment_date"].'</td>
                       
                    
                     <td width="40%">'.$row["posted_by"].'</td> 
                     
                       
                  
                     
                      
                </tr>  
                 
               
           ';
    }




      $output .= ' 
                
                
                <tr style="background-color:black;color:white;font-weight:bolder;">  
                    
                     <td width="40%">Total Delivered &nbsp;Ksh '.number_format($MY_TOTAL_DELIVERED).'</td>
                     <td width="40%">Total Received &nbsp;Ksh '.number_format($MY_TOTAL_PAID).'</td> 
                     <td width="40%">'.$MY_TEMP_VARIABLE.'</td>  
                  
                      
                     
                     
                       
                  
                     
                      
                </tr>  
                 
               
           ';



    $output .= '  
           </table>  
      </div>  
      ';
    echo $output;
}



?>