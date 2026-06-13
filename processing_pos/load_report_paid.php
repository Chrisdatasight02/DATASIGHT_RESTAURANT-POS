<?php

session_start();
require("../db_conn/db.php");

$BILL_STATUS="PAID";
$JUST_A_CEPARATOR=" / ";



$output="";

 date_default_timezone_set('Africa/Nairobi');
                                    $custom_date=date("Y-m-d"); //DATE
                                    $custom_time=date("h:i A"); //TIME
                                    


 

$select_query = "SELECT * FROM sales WHERE my_date='".$custom_date."' AND bill_status='".$BILL_STATUS."' ORDER BY id ASC "; 
 
$result = mysqli_query($conn, $select_query); 

if($result->num_rows === 0){
   echo "<marquee width='300%' direction='right' height='100px'><h4><b>No Reports Yet</b></h4></marquee>";
 }else{

 while($row = mysqli_fetch_array($result)){  
                                 $PATIENT_NUMBER=$row["patient_number"]; //GETTING THE PATIENT NAME AT RUNTIME
                                $Getting_patient_name_query="SELECT * FROM patients WHERE id='".$PATIENT_NUMBER."'";
                                $result_patient_name = mysqli_query($conn, $Getting_patient_name_query);
                                $row_patient_name = mysqli_fetch_array($result_patient_name);
                                  if($row_patient_name){
                                $Retrieved_patient_name=$row_patient_name['name'];
                                $Retrieved_patient_phone=$row_patient_name['phone_number'];
                              }else{
                                die();
                              }
               $output .= '  

                    <tr> 
                          <td style="font-weight:bolder;">' . $row["id"] . '</td>
                          <td style="font-weight:bolder;">' . $Retrieved_patient_name. '</td>
                          <td style="font-weight:bolder;">' . $row["patient_number"] . '</td>
                            <td style="font-weight:bolder;">' . $row["served_by"] . '</td> 
                          <td><input type="button" name="edit" value="Doses" id="'.$row["id"] .'" class="btn btn-sm btn-dark more_details" /></td> 

                           
                          
                          
                     </tr>  
                ';  
           } 

           //echo $output; 

           //$myarray['patients'] = $output;
          
           echo ($output);

}


//closing the connection
mysqli_close($conn);

?>