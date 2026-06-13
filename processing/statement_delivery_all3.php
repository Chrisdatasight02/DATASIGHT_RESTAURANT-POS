<?php

include("../db_conn/db.php");

if(isset($_POST["the_client_name"]))
{
    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "SELECT * FROM sales_delivery2 WHERE client_name= '".$_POST["the_client_name"]."'";

    $result = mysqli_query($conn, $query);





    $output .= '  
      <div class="table-small">  
           <table class="table table-bordered ">
           <thead >
             
             <td><b>Product</b></td>
             <td><b>QTY</b></td>
             <td style="display:none;"><b>product pri key</b></td>
             <td><b>Total</b></td>
             <td style="display:none;"><b>Posted by</b></td>
              <td><b>Date</b></td>
              <td><b>Status</b></td>
              <td><b>Action</b></td>
             
             
           </thead>
           
           
           ';


   


    while($row = mysqli_fetch_array($result))
    {
        $TEMP_STS="UNPAID";
       
         $query3 = "SELECT * FROM sales_item_delivery2 WHERE purchase_id= '".$row["id"]."'  ";
         $result3 = mysqli_query($conn, $query3);
         while($row3 = mysqli_fetch_array($result3)){

            // Check the bill status if status is PAID disable the btn
    $isPaid = ($row3["bill_status"] === "PAID") ? 'disabled' : '';

    

        $output .= ' 
                
                
               <tr>  
            <td width="40%">'.$row3["product_name"].'</td>  
            <td width="40%">'.$row3["qty"].'</td>
            <td width="40%" style="display:none;">'.$row3["product_primary_key"].'</td>
            <td width="40%">'.number_format($row3["total"]).'</td> 
            <td width="40%" style="display:none;">'.$row3["sold_by"].'</td> 
            <td width="40%">'.$row3["my_date"].'</td> 
            <td width="40%">'.$row3["bill_status"].'</td> 
            <td><input type="button" name="Reverse" value="Clear" id="'.$row3["id"].'" class="btn btn-sm btn-dark clearing" '.$isPaid.' /></td> 
        </tr>  
                 
               
           ';
    }
}
    $output .= '  
           </table>  
      </div>  
      ';
    echo $output;
}



?>