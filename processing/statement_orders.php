<?php

include("../db_conn/db.php");

if(isset($_POST["client_id"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM orders_statement WHERE tracking_id= '".$_POST["client_id"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-responsive" id="salesList">  
           <table class="table table-bordered">
           <thead>
           <td style="display:none;"><b>Id</b></td>
             <td><b>initial amount</b></td>
             <td><b>Payment</b></td>
             <td><b>Balance</b></td>
             <td><b>Payment Mode</b></td>
             <td><b>Date</b></td>
            
             
           </thead>
           
           
           ';


   

    


    while($row = mysqli_fetch_array($result))
    {

        $output .= ' 
                <tbody>
                
                <tr>  
                    <td width="70%" style="display:none;">'.$row["id"].'</td>
                     <td width="70%">'.$row["initial_amount"].'</td>  
                  <td width="70%">'.$row["payment"].'</td>
                   <td width="70%">'.$row["balance"].'</td>
                    <td width="70%">'.$row["payment_mode"].'</td>
                     <td width="70%">'.$row["my_date"].'</td>
                       
                      
                  
                      
                    
                      
                </tr>  
                 
               
           ';
    }
    $output .= ' 
          </tbody> 
           </table>  
      </div>  
      ';
    echo $output;
}



?>