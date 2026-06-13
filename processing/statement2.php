<?php

include("../db_conn/db.php");

if(isset($_POST["product_id"]))
{
    $output = '';
    $FROM = $_POST['From'];
    $TO = $_POST['To'];
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM  sales_item WHERE product_primary_key= '".$_POST["product_id"]."' AND my_date BETWEEN '$FROM' AND '$TO' ";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-responsive" id="salesList">  
           <table class="table table-bordered">
           <thead>
           
             <td ><b>Product</b></td>
             <td><b>qty</b></td>
             <td><b>Date</b></td>
  
            
             
           </thead>
           
           
           ';


   

    


    while($row = mysqli_fetch_array($result))
    {

        $output .= ' 
                <tbody>
                
                <tr>  
                   
                       
                  <td width="70%" >'.$row["product_name"].'</td>
                  <td width="70%">'.$row["qty"].'</td>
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