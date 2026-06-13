<?php

session_start();
require("../db_conn/db.php");

$BILL_STATUS="PAID";



$output="";


 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                   



 
 $TotalPatients="SELECT count(patient_number) AS total FROM sales WHERE bill_status='".$BILL_STATUS."' AND my_date='".$custom_date."'";
   $result = mysqli_query($conn,$TotalPatients);
    while ($row =mysqli_fetch_assoc($result))
        {
            $TOTAL_PATIENTS=$row['total'];

          }

          
           echo ($TOTAL_PATIENTS);




//closing the connection
mysqli_close($conn);

?>