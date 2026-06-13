<?php

include("../db_conn/db.php");

if(isset($_POST["transaction_id"]))
{
    $output = '';
    $THE_ST="PAID";
    $qty=$_POST["Quantity"];
    $db_stock_id=$_POST["Product_primary_key"];






   // $connect = mysqli_connect("localhost", "root", "", "t_registration");
    $query = "UPDATE sales_item_delivery2 SET bill_status= '".$THE_ST."' WHERE id= '".$_POST["transaction_id"]."'";

    $result = mysqli_query($conn, $query);



     $get_primary_key="SELECT * FROM sales_item_delivery2 WHERE id= '".$_POST["transaction_id"]."'" ;
       $the_product2=mysqli_query($conn,$get_primary_key);
       if ($primary_key_row=mysqli_fetch_assoc($the_product2)) {
          $THE_PRIMARY_KEY=$primary_key_row['purchase_id'];
          mysqli_free_result($the_product2);
          
       }


        $query99 = "UPDATE sales_delivery2 SET bill_status= '".$THE_ST."' WHERE id= '".$THE_PRIMARY_KEY."'";

    $result99 = mysqli_query($conn, $query99);





     $SELECTING_STOCK="SELECT * FROM product WHERE id='".$db_stock_id."' " ;
       $the_product=mysqli_query($conn,$SELECTING_STOCK);
       if ($product_row=mysqli_fetch_assoc($the_product)) {
          $REAL_QTY=$product_row['quantity'];
          mysqli_free_result($the_product);
          
       }



         //STOCK DEDUCTION AFTER SELLING
    $final_quantity=(float)$REAL_QTY - (float)$qty;
    $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$db_stock_id'";
    if (mysqli_query($conn, $query5)) {

    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }





   

   


   
}



?>