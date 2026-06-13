<?php 


date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
    $txtStartDate=$custom_date;
    $txtStopDate=$custom_date;
// $custom_date=date("Y-m-d"); //DATE
//     $custom_time=date("h:i A"); //TIME
//     $txtStartDate="2022-01-25";
//     $txtStopDate="2022-01-25";





function the_name_invoice(){
  require("../db_conn/db.php");
  $output_invoice="";
  
                
                   $output_invoice .= '

<h3 align="center">REPORT (TODAY)</h3><br />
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
   $sql_header = "SELECT * FROM  hospital_receipt_more_details";
   $stmt_header=mysqli_stmt_init($conn);
   if (! mysqli_stmt_prepare($stmt_header,$sql_header)) {
                echo "SQL Statement failed";
                die();
            }else{
              mysqli_stmt_execute($stmt_header);
              $result_header=mysqli_stmt_get_result($stmt_header);
              while($row_header = mysqli_fetch_array($result_header)){
                  $HEADINGS= $row_header['name'];
                   $output_header .= '

                

                  
                <b align="left" style="font-size: 12px">'.$HEADINGS.'</b><br/>

                 
                          ';
              }
            }

            return $output_header;
}







 function fetch_data(){
  require("../db_conn/db.php");

    global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $output = '';  


     $query_search="SELECT sum(total) AS total,sum(cost_price_total) as total_two FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND status ='$MY_STATUSS'";
        $result = mysqli_query($conn,$query_search);
     $row = mysqli_fetch_assoc($result);
     $TOTAL_SALES=$row['total'];


      $query_search_two="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND mode_of_payment='Mpesa'";
        $result_two = mysqli_query($conn,$query_search_two);
        $row_two = mysqli_fetch_assoc($result_two);


        $query_search_three="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND mode_of_payment='Cash'";
        $result_two_three = mysqli_query($conn,$query_search_three);
        $row_two_three = mysqli_fetch_assoc($result_two_three);
         $total_cash=$row_two_three['total'];



         $query_search_four="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND mode_of_payment='Multi-Payment'";
        $result_two_four = mysqli_query($conn,$query_search_four);
        $query_search_four = mysqli_fetch_assoc($result_two_four);



        $query_search_ten="SELECT sum(amount) AS total FROM expenses WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate'";
        $result_10 = mysqli_query($conn,$query_search_ten);
        $row_10 = mysqli_fetch_assoc($result_10);
          if ($row_10['total']=="") {
        $Expenses=0;
        echo number_format($Expenses);
    }else{
        $Expenses=$row_10['total'];
    // echo number_format($Expenses);
 }



 $query_search_profit="SELECT sum(total) AS total,sum(cost_price_total) as total_two FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND status ='$MY_STATUSS'";
        $result_profit = mysqli_query($conn,$query_search_profit);
        $row_profit = mysqli_fetch_assoc($result_profit);
            $profit=$row_profit['total'] - $row_profit['total_two'];

        

        $results=$total_cash - $Expenses;


        $STSS="UNPAID";
  $query_search_delivery="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND mode_of_payment='Delivery' AND status='$STSS' ";
        $result_delivery = mysqli_query($conn,$query_search_delivery);
        $row_delivery = mysqli_fetch_assoc($result_delivery);
            $row_delivery['total'];



            $STSS2="PAID";
  $query_search_delivery2="SELECT sum(total) AS total FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND mode_of_payment='Delivery' AND status='$STSS2'";
        $result_delivery2 = mysqli_query($conn,$query_search_delivery2);
        $row_delivery2 = mysqli_fetch_assoc($result_delivery2);
            $row_delivery2['total'];

        
      $output .= '

<div class="container">


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">
      <td style="font-weight: bold; width:90px;">Total Sales</td>
      <td>'. number_format($row['total']).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold; width:90px;">Mpesa</td>
      <td>'. number_format($row_two['total']).'</td>                  <!-- INVOICE TO -->
    </tr>
    <tr style="font-size: 12px">
      <td style="font-weight: bold; width:90px;">Cash</td>
      <td>'. number_format($total_cash).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold; width:90px;">Multi-payment</td>
      <td>'. number_format($query_search_four['total']).'</td>                  <!-- INVOICE TO -->
    </tr>
     <tr style="font-size: 12px">
      <td style="font-weight: bold; width:90px;">Expenses</td>
      <td>'. number_format($Expenses).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold; width:90px;">Profit</td>
      <td>'. number_format($profit).'</td>                  <!-- INVOICE TO -->
    </tr>
    <tr style="font-size: 12px">
      <td style="font-weight: bold; width:90px;">Paid Deliveries</td>
      <td>'. number_format($row_delivery2['total']).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold; width:90px;">Pending Deliveries</td>
      <td>'. number_format($row_delivery['total']).'</td>                  <!-- INVOICE TO -->
    </tr>
                  </tbody>   
</table>






</div>
                          ';  
                  






return $output; 


                      }
 
       






 function fetch_data2(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' AND status='$MY_STATUSS' ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);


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
  <thead>
    <tr style="border: 2px solid">
      <th align="center" style="font-weight: bold; width:140px;">Name</th>
      <th align="center" style="font-weight: bold; width:50px;">Price</th>
      <th align="center" style="font-weight: bold; width:50px;">qty</th>
      <th align="center" style="font-weight: bold; width:70px;">Total</th>
      <th align="center" style="font-weight: bold; width:90px;">Payment</th>
      <th align="center" style="font-weight: bold; width:70px;">Date</th>
      <th align="center" style="font-weight: bold; width:70px;">Time</th>
    </tr>
  </thead>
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
      

     $content .= the_name_invoice();
      //$content .= header_logo();
     // $content .= header_data();
      $content .= fetch_data();
      $content .= fetch_data2(); 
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




