<?php

include("../db_conn/db.php");

if(isset($_POST["client_id"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM payments_supplier WHERE tracking_supplier_id= '".$_POST["client_id"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-small">  
           <table class="table table-bordered ">
           <thead >
             <td><b>Initial Amount</b></td>
             <td><b>Amount Paid</b></td>
             <td><b>Date</b></td>
             <td><b>Payment Method</b></td>
             
             <td><b>Balance</b></td>
            
             
           </thead>
           
           
           ';


   

    if (mysqli_num_rows($result) <1) {
  echo "<b style='color:red'>No Payments Received Yet</b>";
}


    while($row = mysqli_fetch_array($result))
    {



        $output .= ' 
                
                
                <tr>  
                    
                     <td width="70%">'.$row["initial_amount"].'</td>  
                  
                       
                     <td width="70%">'.$row["amount_paid"].'</td>
                     <td width="70%">'.$row["date"].'</td> 
                      <td width="70%">'.$row["payment_method"].'</td>
                       
                  
                      
                     <td width="70%"><b>'.number_format($row["balance"]).'</b></td> 
                      
                </tr>  
                 
               
           ';
    }
    $output .= '  
           </table>  
      </div>  
      ';
    echo $output;
}



?>