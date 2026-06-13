<?php 


date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
   
    
    
    $txtStartDate=$_GET['startDate'];
    $txtStopDate=$_GET['stopDate'];

//THE GET VARIABLE
$counter=2;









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
      <th style="width:40px;"><b>YEAR</b></th>
      <th style="width:155px;"><b>PRODUCT</b></th>
      <th style="width:60px;"><b>MONTH</b></th>
      <th style="width:50px;"><b>QTY</b></th>
      <th><b>TOTAL</b></th>
      <th><b>TOTAL COST PRICE</b></th>
       <th><b>MARGIN</b></th>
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


         $sql2 = "select product_name as my_product_name, year(my_date) as my_year,date_format(my_date,'%M') as my_month,sum(qty) as my_qty,sum(total) as my_total,cost_price_total as my_total_cost_price from sales_item WHERE my_date BETWEEN .".$txtStartDate.". AND '".$txtStopDate."' group by product_name, year(my_date),month(my_date) order by product_name, year(my_date),month(my_date) ";
             $fire2 = mysqli_query($conn,$sql2);
             while ($result2 = mysqli_fetch_assoc($fire2)) {



      $output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">

      <td style="width:40px;">'. $result2['my_year'].'</td>
      <td style="width:155px;">'. $result2['my_product_name'].'</td>
      <td style="width:60px;">'. $result2['my_month'].'</td>                  <!-- INVOICE TO -->
      
      <td style="width:50px;">'. number_format($result2['my_qty']).'</td>
      <td style="text-align:right">'. number_format($result2['my_total']).'</td>
      <td style="text-align:right">'. number_format($result2['my_total_cost_price']).'</td>
      <td style="text-align:right">'. number_format($result2['my_total'] - $result2['my_total_cost_price']).'</td>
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




