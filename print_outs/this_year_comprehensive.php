<?php 


date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
   

    $txtStartDate="2022-01-25";
    $txtStopDate="2022-01-25";

//THE GET VARIABLE
$counter=2;



function the_name_invoice(){
  require("../db_conn/db.php");
  $output_invoice="";
  
                
                   $output_invoice .= '

<h3 align="center">REPORT (LAST 7 DAYS)</h3><br />
                          ';
            

            return $output_invoice;
}





function header_logo(){
  require("../db_conn/db.php");
  $output_logo="";
  $output_logo .= '
        <img src="../logo/delivery.jpg"><br/>
         
                ';
            return $output_logo;
}



function report_one_heading(){
  $output_header="";
       $output_header .= '

                <h3 style="text-align: center;">TOTAL PRODUCT SALE PER YEAR REPORT</h3>

              ';

            return $output_header;
}






function report_one_head(){
  $output_header="";
       $output_header .= '

                   <table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>
    <tr>
      <th><b>YEAR</b></th>
      <th><b>PRODUCT</b></th>
      <th><b>MONTH</b></th>
      <th><b>QUANTITY</b></th>
      <th><b>TOTAL</b></th>
    </tr>
  </thead>
  
</table>

              ';

            return $output_header;
}







 function report_one_data(){
  require("../db_conn/db.php");
  //THE GET VARIABLE
   global $txtStartDate;
   global $txtStopDate;
 $output="";


          $sql2 = "select product_name as my_product_name, year(my_date) as my_year,date_format(my_date,'%M') as my_month,sum(qty) as my_qty,sum(total) as my_total from sales_item WHERE my_date BETWEEN .".$txtStartDate.". AND '".$txtStopDate."' group by product_name, year(my_date),month(my_date) order by product_name, year(my_date),month(my_date) ";
             $fire2 = mysqli_query($conn,$sql2);
             while ($result2 = mysqli_fetch_assoc($fire2)) {



      $output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">

      <td>'. $result2['my_year'].'</td>
      <td>'. $result2['my_product_name'].'</td>
      <td>'. $result2['my_month'].'</td>                  <!-- INVOICE TO -->
      
      <td>'. $result2['my_qty'].'</td>
      <td>'. $result2['my_total'].'</td>
    </tr>
    
                  </tbody>   
</table>


                          ';  


}

return $output; 


 


                      }




 function fetch_data_second(){
  require("../db_conn/db.php");
  //THE GET VARIABLE
  GLOBAL $counter;
  $counter--;
  date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
   

  $custom_date2=date("Y-m-d",strtotime("-".$counter." years")); //DATE
  $parts=explode('-', $custom_date2);//to get only the year
  $parts[0];
$output="";
$output2="";



$sql = "SELECT * FROM sales_item WHERE year(my_date) ='".$parts[0]."'  ORDER BY my_date";

$fire = mysqli_query($conn,$sql);
              
          while ($result = mysqli_fetch_assoc($fire)) {


            $FETCHED_YEAR=$result['my_date'];

          $sql2 = "SELECT DISTINCT  date_format(my_date,'%M') as my_month,date_format(my_date,'%D') as my_day,product_name as product_name,sum(total) as my_total from sales_item WHERE year(my_date) ='".$parts[0]."' GROUP BY year(my_date),month(my_date) ORDER BY year(my_date),month(my_date) ";
             $fire2 = mysqli_query($conn,$sql2);
             while ($result2 = mysqli_fetch_assoc($fire2)) {

      $output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">

      <td>'. $result2['my_month'].'</td>
      <td>'. $FETCHED_YEAR.'</td>
      <td>'. $result2['product_name'].'</td>                  <!-- INVOICE TO -->
      
      <td>'. $result2['my_total'].'</td>
    </tr>
    
                  </tbody>   
</table>


                          ';  


}


}

//$counter--;
    


return $output; 


 


                      }



                      function fetch_data_third(){
  require("../db_conn/db.php");
  //THE GET VARIABLE
  GLOBAL $counter;
  $counter--;
  date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
   

  $custom_date2=date("Y-m-d",strtotime("-".$counter." years")); //DATE
  $parts=explode('-', $custom_date2);//to get only the year
  $parts[0];
$output="";
$output2="";



$sql = "SELECT * FROM sales_item WHERE year(my_date) ='".$parts[0]."'  ORDER BY my_date";

$fire = mysqli_query($conn,$sql);
              
          while ($result = mysqli_fetch_assoc($fire)) {


            $FETCHED_YEAR=$result['my_date'];

          $sql2 = "SELECT DISTINCT date_format(my_date,'%M') as my_month,date_format(my_date,'%D') as my_day,product_name as product_name,sum(total) as my_total from sales_item WHERE year(my_date) ='".$parts[0]."' GROUP BY year(my_date),month(my_date) ORDER BY year(my_date),month(my_date) ";
             $fire2 = mysqli_query($conn,$sql2);
             while ($result2 = mysqli_fetch_assoc($fire2)) {

      $output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">

      <td>'. $result2['my_month'].'</td>
      <td>'. $FETCHED_YEAR.'</td>
      <td>'. $result2['product_name'].'</td>                  <!-- INVOICE TO -->
      
      <td>'. $result2['my_total'].'</td>
    </tr>
    
                  </tbody>   
</table>


                          ';  


}


}

//$counter--;
    


return $output; 


 


                      }
 
       






 function fetch_data2(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -6 DAY AND status='$MY_STATUSS' ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

$output .= '
      
<table cellspacing="1" cellpadding="4" border="1">
  <thead>
    <tr >
      <th align="center" style="font-weight: bold; width:140px;">Product</th>
      <th align="center" style="font-weight: bold; width:50px;">Price</th>
      <th align="center" style="font-weight: bold; width:50px;">qty</th>
      <th align="center" style="font-weight: bold; width:70px;">Total</th>
      <th align="center" style="font-weight: bold; width:90px;">Payment</th>
      <th align="center" style="font-weight: bold; width:70px;">Date</th>
      <th align="center" style="font-weight: bold; width:70px;">Time</th>
    </tr>
  </thead>
</table>
                 '; 

    while($row = mysqli_fetch_array($result))
    {

                $THE_PRODUCT_NAME=$row["product_name"];
                $THE_SELLING_PRICE=$row["selling_price"];
                $THE_QTY=$row["qty"];
                $THE_TOTAL=$row["total"];
                $THE_MODE_OF_PAYMENT=$row["mode_of_payment"];
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '

<table cellspacing="1" cellpadding="4" border="1">
  
  <tbody>
    <tr>
      <td style="width:140px;">'.$THE_PRODUCT_NAME.'</td>
      <td style="width:50px;">'.$THE_SELLING_PRICE.'</td>
      <td style="width:50px;">'.$THE_QTY.'</td>
      <td align="right" style="width:70px;">'.number_format($THE_TOTAL,2).'</td>
      <td style="width:90px;">'.$THE_MODE_OF_PAYMENT.'</td>
      <td style="width:70px;">'.$THE_MY_DATE.'</td>
      <td style="width:70px;">'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }












function verified_by(){
  require("../db_conn/db.php");
  $verified="";
  $verified .= '
        
          <b style="font-size: 12px" align="left">Verified By ..................................................................   Sign.................  Date...........................</b><br/>
         
                ';
            return $verified;
}





require_once('../tcpdf/tcpdf.php');  
      $obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);  
      $obj_pdf->SetCreator(PDF_CREATOR);  
      $obj_pdf->SetTitle("INVOICE");  
      $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
      $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
      $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
      $obj_pdf->SetDefaultMonospacedFont('helvetica');  
      $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
      $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
      $obj_pdf->setPrintHeader(false);  
      $obj_pdf->setPrintFooter(false);  
      $obj_pdf->SetAutoPageBreak(TRUE, 10);  
      $obj_pdf->SetFont('helvetica', '', 12);  
      // Image example with resizing
$obj_pdf->Image('../logo/logo.png', 15, 140, 75, 113, 'JPG', 'http://www.tcpdf.org', '', true, 150, '', false, false, 1, false, false, false);
      $obj_pdf->AddPage(); 
      $content = '';  
      

   //  $content .= the_name_invoice();
      $content .= report_one_heading();
      $content .= report_one_head();
      $content .= report_one_data();
    // $content .= fetch_data_second();
    // $content .= fetch_data_third(); 
       $content .= '  
      <br><br> <br>
      ';
     // $content .= verified_by();  
      //$content .= '</table>';  
      $obj_pdf->writeHTML($content);  
      $obj_pdf->Output('INVOICE.pdf', 'I');  

?>


<!DOCTYPE html>
<html>
<head>
  <title></title>
    <!-- JQUERY -->
<script src="../libs/jquery/jquery.js"></script>

<!-- FONT AWSOME CDN -->
<link href="../fontawesome/css/all.css" rel="stylesheet">
 
    <!-- Jquery Confirm-->
    <link rel="stylesheet" type="text/css" href="../libs/jquery confirm/css/jquery-confirm.css">
    <script src="../libs/jquery confirm/js/jquery-confirm.js"></script>

  

<!-- Bootstrap core CSS -->
  <link href="../libs/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <script src="../libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</head>
<body>


</body>
</html>




