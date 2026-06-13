<?php
include("../db_conn/db.php");


$id=$_POST['product_id'];
$Quantity=$_POST['Quantity'];
$my_id=$_POST['my_id'];


    $SELECTING_STOCK="SELECT * FROM product WHERE id='".$id."' " ;
       $the_product=mysqli_query($conn,$SELECTING_STOCK);
       if ($product_row=mysqli_fetch_assoc($the_product)) {
          $REAL_QTY=$product_row['quantity'];
          //mysqli_free_result($the_product);
          
       }


    //STOCK DEDUCTION AFTER SELLING
    $final_quantity=(float)$REAL_QTY + (float)$Quantity;
    $query5="UPDATE product SET quantity='$final_quantity' WHERE id='$id'";
    if (mysqli_query($conn, $query5)) {

    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }


$the_received="YES";
    $my_update="UPDATE sales_item_transfer_from_other_shops SET received='".$the_received."' WHERE id='".$my_id."' ";
mysqli_query($conn, $my_update);

?>