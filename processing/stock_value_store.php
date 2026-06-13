<?php
session_start();
include("../db_conn/db.php");


   
    // $ok=0;
    // $temp_value="";
    // $r="";
    // $ans="";
    // $ww="";
    $cc=0;
$checking=0;
 $query = "SELECT * FROM store WHERE price_cost>$checking AND price_cost>$checking AND quantity>$checking ORDER BY id ASC ";
       

        $result = mysqli_query($conn, $query);


    while($row = mysqli_fetch_array($result)){
     
  

 $my_qty=$row["quantity"];
 $my_price=$row["price_cost"];
 if (!$my_qty <=0 || !$my_price<=0 ) {
    $r=$row["price_cost"];
    $ans=$row["quantity"];

 $abss=$r * $ans;
     $cc+=$abss;
 
 // echo $cc;
 // echo "<br>";

 }

    
    }

    echo $cc;
//echo "<br>";


