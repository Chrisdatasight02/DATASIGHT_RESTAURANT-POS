<?php

include("../db_conn/db.php");

if(isset($_POST["the_client_name"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM deliveries_payments_updated2 WHERE paid_for_which_client= '".$_POST["the_client_name"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-small">  
           <table class="table table-bordered ">
           <thead >
             
             <td><b>Amount</b></td>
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
                    
                     <td width="40%">'.$row["amount"].'</td>  
                  
                       
                     <td width="40%">'.$row["payment_date"].'</td>
                     <td width="40%">'.$row["paid_by"].'</td> 
                     
                       
                  
                     
                      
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