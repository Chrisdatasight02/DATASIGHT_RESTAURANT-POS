<?php 








function the_name_invoice(){
  require("../db_conn/db.php");
  $output_invoice="";
  $START_DATE=$_GET['START_DATE'];
 $STOP_DATE=$_GET['STOP_DATE'];
                
                   $output_invoice .= '

<h3 align="center">REPORT FROM <i>'.$START_DATE.'</i> TO <i>'.$STOP_DATE.'</i></h3><br />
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






function header_data(){
  require("../db_conn/db.php");
  $output_header="";
  $output_header2="";
   $sql_header = "SELECT * FROM  all_receipts_header";
   $stmt_header=mysqli_stmt_init($conn);
   if (! mysqli_stmt_prepare($stmt_header,$sql_header)) {
                echo "SQL Statement failed";
                die();
            }else{
              mysqli_stmt_execute($stmt_header);
              $result_header=mysqli_stmt_get_result($stmt_header);
              while($row_header = mysqli_fetch_array($result_header)){
                  $HEADINGS= $row_header['hospital_name'];
                   $output_header .= '

                

                  
                <b align="left" style="font-size: 12px">'.$HEADINGS.'</b><br/>

                 
                          ';
              }
            }

            return $output_header;
}








function my_head(){
   $output = '';
  $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <thead>
    <tr style="background-color:black;color:white;">
      
      <th ><b>USER</b></th>
      <th><b>Total</b></th>
      
      
    </tr>
  </thead>
  
</table>

                          ';  
 return $output;  
}





function all_sales_my_head(){
   $output = '';
  $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <thead>
    <tr style="background-color:black;color:white;">
      
      <th ><b>Product</b></th>
      <th><b>Price</b></th>
      <th ><b>QTY</b></th>
      <th><b>Total</b></th>
       <th><b>USER</b></th>
      
      
    </tr>
  </thead>
  
</table>

                          ';  
 return $output;  
}











function totals(){

    require("../db_conn/db.php");
 $START_DATE=$_GET['START_DATE'];
 $STOP_DATE=$_GET['STOP_DATE']; 
      $output = '';
      
      $sql = "SELECT sum(total) as tot,sold_by FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' GROUP BY sold_by;";
      $cash_totals=mysqli_query($conn,$sql);
     // if(mysqli_num_rows($cash_totals) > 0){
      while($row=mysqli_fetch_array($cash_totals)){
       $TOT=$row['tot'];
       $SOLD_BY=$row['sold_by'];
        $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  
    <tr>
      
      <th><b>'.strtoupper($SOLD_BY).'</b></th>
      <th><b>'.number_format($TOT,2).'</b></th>
      
      
    </tr>
  
  
</table>

                          '; 

 
}

  
return $output;
}







function All_sales(){

    require("../db_conn/db.php");
 $START_DATE=$_GET['START_DATE'];
 $STOP_DATE=$_GET['STOP_DATE']; 
      $output = '';
      $x="LIPA MDOGO";
    $sql = "SELECT * FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."'  ORDER BY sold_by ASC;";
      $cash_totals=mysqli_query($conn,$sql);
     // if(mysqli_num_rows($cash_totals) > 0){
      while($row=mysqli_fetch_array($cash_totals)){
       $PRODUCT_NAME=$row['product_name'];
       $SELLING_PRICE=$row['selling_price'];
       $QTY=$row['qty'];
       $TOTAL=$row['total'];
       $SOLD_BY=$row['sold_by'];
        $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  
    <tr>
      
      <th><b>'.strtoupper($PRODUCT_NAME).'</b></th>
      <th><b>'.number_format($SELLING_PRICE,2).'</b></th>
      <th><b>'.$QTY.'</b></th>
      <th><b>'.number_format($TOTAL,2).'</b></th>
      <th><b>'.strtoupper($SOLD_BY).'</b></th>
      
      
    </tr>
  
  
</table>

                          '; 

 
}

  
return $output;
}















require_once('../tcpdf/tcpdf.php');  
      $obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);  
      $obj_pdf->SetCreator(PDF_CREATOR);  
      $obj_pdf->SetTitle("REPORT");  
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
      

      $content .= the_name_invoice();
      //$content .= header_logo();
      $content .= header_data();
      //$content .= fetch_data2(); 
       $content .= '  
      <br><br>
      ';                                          
       $content .= my_head();
      $content .= totals();
       $content .='<br><br><br>';
     //   $content .='<b>CASH TRANSACTIONS</b>  <br>';
        $content .= all_sales_my_head();
        $content .= All_sales();
     //  $content .= cash_transactions();

     //   $content .='<br><br><br>';
     //   $content .='<b>MPESA TRANSACTIONS</b>  <br>';
     //   $content .= my_head();
     //  $content .= mpesa_transactions();
     

     // $content .='<br><br><br>';
     //   $content .='<b>BANK TRANSACTIONS</b>  <br>';
     //   $content .= my_head();
     //  $content .= bank_transactions();


     // $content .='<br><br><br>';
     //   $content .='<b>MULTI-PAYMENT TRANSACTIONS</b>  <br>';
     //   $content .= my_head();
     //  $content .= multipayment_transactions();
     // $content .= fetch_data2(); 
      //  $content .= '  
      // <br><br> <br>
      // ';
     // $content .= verified_by();  
      //$content .= '</table>';  
      $obj_pdf->writeHTML($content);  
      $obj_pdf->Output('REPORT.pdf', 'I');  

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




