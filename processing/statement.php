<?php

include("../db_conn/db.php");

if(isset($_POST["client_id"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM  sales_item_stock_tracking WHERE product_primary_key= '".$_POST["client_id"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-responsive" id="salesList">  
           <table class="table table-bordered">
           <thead>
           
             <td ><b>Opening Stock</b></td>
             <td><b>qty sold</b></td>
             <td ><b>balance</b></td>
             <td><b>Date</b></td>
            
             
           </thead>
           
           
           ';


   

    


    while($row = mysqli_fetch_array($result))
    {

        $output .= ' 
                <tbody>
                
                <tr>  
                   
                       
                  <td width="70%" >'.$row["initial_qty"].'</td>
                  <td width="70%">'.$row["qty_sold"].'</td>
                  <td width="70%" >'.$row["balance_after_selling"].'</td>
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