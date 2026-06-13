<?php

session_start();
require("../db_conn/db.php");

$START_DATE=$_POST['START_DATE'];
$STOP_DATE=$_POST['STOP_DATE'];
$output="";
$output2="";
$output3="";
$output4="";
$output5="";
$output6="";
$MY_ID="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 $MY_PAYMENT_MODE_ONE="LIPA MDOGO";
  $MY_PAYMENT_MODE_TWO="DELIVERY";
  $IS_BACK_DATED="NO";


    $output .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Payment Mode</td>
                          <td style="font-weight:bolder;">Total</td>
                          
                     </tr> 
                ';




// SQL query to categorize payment modes and calculate totals
$sql = "SELECT payment_mode, SUM(the_amount) AS total_amount FROM n_payments WHERE payment_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' GROUP BY payment_mode";
$result = $conn->query($sql);

// Check if there are results and display them
if ($result->num_rows > 0) {
    // Output data for each row
    while($row = $result->fetch_assoc()) {
        

            $output .= '  
                    
                    <tr> 
                         
                          <td style="font-weight:bolder;">' .  $row["payment_mode"] . '</td>
                            <td style="font-weight:bolder;">' .  number_format($row["total_amount"]) . '</td>
                             
                          
                         

                     </tr> 

                '; 
    }
} else {
    echo "0 results";
}







echo  $output;













    $output3 .= '  
                    
                    <tr> 
                         <td style="font-weight:bolder;"><br><br></td>
                        
                          
                         

                     </tr> 

                        <tr> 
                        
                         <td colspan="2" style="font-weight:bolder;color:red;">BREAK DOWN</td>
                          
                         

                     </tr> 

                '; 




  $output2 .= '  
               
                    <tr style="background-color:blue;color:white;"> 
                          <td style="font-weight:bolder;">Payment Mode</td>
                          <td style="font-weight:bolder;">Amount</td>
                           <td style="font-weight:bolder;">Date</td>
                          
                     </tr> 
                ';




$sql2 = "SELECT * FROM n_payments WHERE payment_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' ORDER BY payment_mode";
$result2 = $conn->query($sql2);

// Check if there are result2s and display them
if ($result2->num_rows > 0) {
    // Output data for each row
    while($row2 = $result2->fetch_assoc()) {
        

            $output2 .= '  
                    
                    <tr> 
                         
                          <td style="font-weight:bolder;">' .  $row2["payment_mode"] . '</td>
                            <td style="font-weight:bolder;">' .  number_format($row2["the_amount"]) . '</td>
                             <td style="font-weight:bolder;">' .  $row2["payment_date"] . '</td>
                             
                          
                         

                     </tr> 

                '; 
    }
} else {
    echo "0 results";
}


echo $output3;
echo $output2;






//closing the connection
mysqli_close($conn);

?>








