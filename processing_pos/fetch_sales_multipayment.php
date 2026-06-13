<?php

include("../db_conn/db.php");


    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
 date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME   

$SALES_ID=$_POST['id'];

       
   $query="SELECT * FROM sales_item_multi_payment WHERE purchase_id='".$SALES_ID."' ";  

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) <0) {
     echo "<center>No Records found within the search criteria</center>";
    }else{
    while($row = mysqli_fetch_array($result))
    {
      //GETTING THE CLIENT NAME FROM SALES TABLE AT RUNTIME START
      $PRODUCT_NAME=$row["product_name"];
       $QTY=$row["qty"];
       $SELLING_PRICE=$row["selling_price"];
        $TOTAL=$row["total"];


        $output .= ' 
                  
               <tr>  
                    <td style="font-weight:bolder">'.$PRODUCT_NAME.'</td>
                  <td style="font-weight:bolder">'.number_format($SELLING_PRICE,2).'</td>
                  <td style="font-weight:bolder">'.$QTY.'</td>
                  <td style="font-weight:bolder">'.number_format($TOTAL,2).'</td>  
                </tr> 
               
           ';
    }
   }
echo $output;




?>