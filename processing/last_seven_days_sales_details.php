<?php

include("../db_conn/db.php");


    $output = '';
   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
 date_default_timezone_set('Africa/Nairobi');
        $my_date=date("Y-m-d"); //DATE
        $my_time=date("h:i A"); //TIME   

for ($i=0; $i <7 ; $i++) { 
    # code...
    $timestamp=time();
    $tm=86400*$i;
    $tm=$timestamp - $tm;
    $the_date=date("Y-m-d",$tm);
    
}
$my_custom_date=$the_date;

        $MY_STATUSS="PAID";
        $rr="Transfer";
    $query = "SELECT * FROM sales_item WHERE my_date BETWEEN '$my_custom_date' AND '$my_date' AND bill_status='$MY_STATUSS'  ORDER BY purchase_id ASC ";
     

    $result = mysqli_query($conn, $query);


    while($row = mysqli_fetch_array($result))
    {

        $output .= ' 
                
                
                <tr>  
                    <td>'.$row["product_name"].'</td>
                  <td>'.$row["selling_price"].'</td>  
                  <td>'.$row["qty"].'</td>
                  <td>'.$row["total"].'</td>
                  <td>'.$row["payment_mode"].'</td>
                  <td>'.$row["sold_by"].'</td>
                  <td>'.$row["custom_time"].'</td>
                  <td ><input type="button" name="delete" value="Reverse" class="btn btn-danger btn-sm deleteHandler" id="' . $row["id"] . '"/></td>
            <td style="display: none"><?php echo $row["product_name"];?></td>

                       
                     
                      
                </tr>  
                 
               
           ';
    }
   
echo $output;




?>