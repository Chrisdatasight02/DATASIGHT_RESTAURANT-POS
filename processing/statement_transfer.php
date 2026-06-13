<?php

include("../db_conn/db.php");

if(isset($_POST["client_id"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM sales_item_transfer WHERE purchase_id= '".$_POST["client_id"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-responsive" id="salesList">  
           <table class="table table-bordered">
           <thead>
           <td  style="display:none;"><b>Id</b></td>
             <td><b>Product Name</b></td>
             <td  style="display:none;"><b>Price</b></td>
             <td><b>Quantity</b></td>
             <td  style="display:none;"><b>Total</b></td>
            
             
           </thead>
           
           
           ';


   

    


    while($row = mysqli_fetch_array($result))
    {

        $output .= ' 
                <tbody>
                
                <tr>  
                    <td width="70%" style="display:none;">'.$row["id"].'</td>
                     <td width="70%">'.$row["product_name"].'</td>  
                  <td width="70%"  style="display:none;">'.$row["selling_price"].'</td>
                       
                     <td width="70%" contenteditable><b class="add_qty2" >'.$row["qty"].'</b></td>  
                  
                      
                     <td width="70%" contenteditable  style="display:none;"><b>'.number_format($row["total"]).'</b></td> 
                      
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