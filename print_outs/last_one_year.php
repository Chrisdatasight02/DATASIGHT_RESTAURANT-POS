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
  date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //Time

  require("../db_conn/db.php");
  $output_invoice="";
  
                
                   $output_invoice .= '

<h3 align="center" style="background-color:black;color:white;">REPORT (LAST 365 DAYS)</h3><br />

 <h5 style="font-weight:bold">Generated on: '.$custom_date.'</h5>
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

      //FOR CASH, MPESA,AND BANK
     $query_search="SELECT sum(total) AS total,sum(cost_price_total) as total_two FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status ='$MY_STATUSS'";
        $result = mysqli_query($conn,$query_search);
     $row = mysqli_fetch_assoc($result);
     $TOTAL_SALES=$row['total'];
     $TOTAL_COST_PRICE=$row['total_two'];


      //FOR MULTIPAYMENT
     $query_search_multipayment="SELECT sum(total) AS total_multipayment,sum(cost_price_total) as total_two_multipayment FROM sales_item_multi_payment  WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status ='$MY_STATUSS'";
        $result_multipayment = mysqli_query($conn,$query_search_multipayment);
     $row_multipayment = mysqli_fetch_assoc($result_multipayment);
     $TOTAL_SALES_MULTIPAYMENT=$row_multipayment['total_multipayment'];
     $TOTAL_COST_PRICE_MULTIPAYMENT=$row_multipayment['total_two_multipayment'];

     //CALCULATING TOTAL SALES
     $FINAL_TOTAL_SALES=$TOTAL_SALES + $TOTAL_SALES_MULTIPAYMENT;
     $FINAL_TOTAL_COST_PRICE=$TOTAL_COST_PRICE +  $TOTAL_COST_PRICE_MULTIPAYMENT;



     //CALCULATING MPESA SALES
      $query_search_two_mpesa="SELECT sum(total) AS total_mpesa FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND payment_mode='MPESA'";
        $result_two_mpesa = mysqli_query($conn,$query_search_two_mpesa);
        $row_two_mpesa = mysqli_fetch_assoc($result_two_mpesa);
        $MY_TOTAL_MPESA=$row_two_mpesa['total_mpesa'];

        $query_search_two_mpesa_multipayment="SELECT sum(mpesa) AS total_mpesa_multipayment FROM sales_multi_payment  WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='PAID'";
        $result_two_mpesa_multipayment = mysqli_query($conn,$query_search_two_mpesa_multipayment);
        $row_two_mpesa_multipayment = mysqli_fetch_assoc($result_two_mpesa_multipayment);
        $MY_TOTAL_MPESA_MULTIPAYMENT=$row_two_mpesa_multipayment['total_mpesa_multipayment'];

        $MY_TOTAL_MPESA_TRANSACTIONS=$MY_TOTAL_MPESA + $MY_TOTAL_MPESA_MULTIPAYMENT;


         //CALCULATING CASH SALES
      $query_search_two_cash="SELECT sum(total) AS total_cash FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND payment_mode='CASH'";
        $result_two_cash = mysqli_query($conn,$query_search_two_cash);
        $row_two_cash = mysqli_fetch_assoc($result_two_cash);
        $MY_TOTAL_CASH=$row_two_cash['total_cash'];

        $query_search_two_cash_multipayment="SELECT sum(cash) AS total_cash_multipayment FROM sales_multi_payment  WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='PAID'";
        $result_two_cash_multipayment = mysqli_query($conn,$query_search_two_cash_multipayment);
        $row_two_cash_multipayment = mysqli_fetch_assoc($result_two_cash_multipayment);
        $MY_TOTAL_CASH_MULTIPAYMENT=$row_two_cash_multipayment['total_cash_multipayment'];

        $MY_TOTAL_CASH_TRANSACTIONS=$MY_TOTAL_CASH + $MY_TOTAL_CASH_MULTIPAYMENT;


            //CALCULATING BANK SALES
      $query_search_two_bank="SELECT sum(total) AS total_bank FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND payment_mode='BANK'";
        $result_two_bank = mysqli_query($conn,$query_search_two_bank);
        $row_two_bank = mysqli_fetch_assoc($result_two_bank);
        $MY_TOTAL_BANK=$row_two_bank['total_bank'];



        //CALCULATE DELIVERIES UNPAID
        $query_search_two_unpaid_deliveries="SELECT sum(total) AS total_unpaid_deliveries FROM sales_item_delivery WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='UNPAID'";
        $result_two_unpaid_deliveries = mysqli_query($conn,$query_search_two_unpaid_deliveries);
        $row_two_unpaid_deliveries = mysqli_fetch_assoc($result_two_unpaid_deliveries);
        $MY_TOTAL_UNPAID_DELIVERIES=$row_two_unpaid_deliveries['total_unpaid_deliveries'];


        //CALCULATE DELIVERIES PAID
        $query_search_two_paid_deliveries="SELECT sum(total) AS total_paid_deliveries FROM sales_item_delivery WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='PAID'";
        $result_two_paid_deliveries = mysqli_query($conn,$query_search_two_paid_deliveries);
        $row_two_paid_deliveries = mysqli_fetch_assoc($result_two_paid_deliveries);
        $MY_TOTAL_PAID_DELIVERIES=$row_two_paid_deliveries['total_paid_deliveries'];

       




        //CALCULATE EXPENSES
        $query_search_ten="SELECT sum(amount) AS total_expenses FROM expenses WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY";
        $result_10 = mysqli_query($conn,$query_search_ten);
        $row_10 = mysqli_fetch_assoc($result_10);
          if ($row_10['total_expenses']=="") {
        $Expenses=0;
        echo number_format($Expenses);
    }else{
        $Expenses=$row_10['total_expenses'];
    // echo number_format($Expenses);
 }


$MY_GROSS_SALES=$FINAL_TOTAL_SALES - $Expenses;

        
      $output .= '

<div class="container">


<table cellspacing="0.2" cellpadding="1" border="0.2">
                  <tbody>
    <tr style="font-size: 12px">
      <td style="font-weight: bold;">Total Sales</td>
      <td>'. number_format($FINAL_TOTAL_SALES).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold;">Total Cost</td>
      <td>'. number_format($FINAL_TOTAL_COST_PRICE).'</td>                  <!-- INVOICE TO -->
    </tr>
    <tr style="font-size: 12px">
      <td style="font-weight: bold; ">Mpesa</td>
      <td>'. number_format($MY_TOTAL_MPESA_TRANSACTIONS).'</td>                        <!-- PATIENT NAME -->
       <td style="font-weight: bold; ">Cash</td>
      <td>'. number_format($MY_TOTAL_CASH_TRANSACTIONS).'</td> 
    </tr>
     <tr style="font-size: 12px">
      <td style="font-weight: bold;">Bank</td>
      <td>'. number_format($MY_TOTAL_BANK).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold;">Expenses</td>
      <td>'. number_format($Expenses).'</td>                  <!-- INVOICE TO -->
    </tr>
     <tr style="font-size: 12px">
      <td style="font-weight: bold;"></td>
      <td></td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold;">Gross Profit Margin</td>
      <td>'. number_format($FINAL_TOTAL_SALES - $FINAL_TOTAL_COST_PRICE ).'</td>                  <!-- INVOICE TO -->
    </tr>
    <br><br>
     <tr style="font-size: 12px">
      <td style="font-weight: bold;">Unpaid Deliveries</td>
      <td>'. number_format($MY_TOTAL_UNPAID_DELIVERIES).'</td>                        <!-- PATIENT NAME -->
      <td style="font-weight: bold;">Paid Deliveries</td>
      <td>'. number_format($MY_TOTAL_PAID_DELIVERIES).'</td>                  <!-- INVOICE TO -->
    </tr>
    
    
                  </tbody>   
</table>






</div>
                          ';  
                  






return $output; 


                      }
 
       






 function fetch_cash_sales(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $MY_CASH_PAYMENT="CASH";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS' AND payment_mode='$MY_CASH_PAYMENT' ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">CASH SALES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Payment Mode</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MODE_OF_PAYMENT=$row["payment_mode"];
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MODE_OF_PAYMENT.'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }



  function fetch_mpesa_sales(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $MY_MPESA_PAYMENT="MPESA";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS' AND payment_mode='$MY_MPESA_PAYMENT' ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">MPESA SALES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Payment Mode</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MODE_OF_PAYMENT=$row["payment_mode"];
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MODE_OF_PAYMENT.'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }



   function fetch_bank_sales(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $MY_MPESA_PAYMENT="BANK";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS' AND payment_mode='$MY_MPESA_PAYMENT' ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">BANK SALES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Payment Mode</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MODE_OF_PAYMENT=$row["payment_mode"];
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MODE_OF_PAYMENT.'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }





   function fetch_multipayment_sales(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $MY_MPESA_PAYMENT="BANK";
    $output = ''; 

      
       
         $query = "SELECT * FROM  sales_item_multi_payment WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS'  ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">MULTIPAYMENT SALES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Payment Mode</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MODE_OF_PAYMENT=$row["payment_mode"];
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MODE_OF_PAYMENT.'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }



    function fetch_paid_deliveries(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="PAID";
    $MY_MPESA_PAYMENT="BANK";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item_delivery WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS'  ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">PAID DELIVERIES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }



     function fetch_unpaid_deliveries(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="UNPAID";
    $MY_MPESA_PAYMENT="BANK";
    $output = ''; 

      
       
         $query = "SELECT * FROM sales_item_delivery WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY AND bill_status='$MY_STATUSS'  ORDER BY purchase_id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">UNPAID DELIVERIES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Product</th>
      <th align="center" style="font-weight: bold;">Price</th>
      <th align="center" style="font-weight: bold;">qty</th>
      <th align="center" style="font-weight: bold;">Total</th>
      <th align="center" style="font-weight: bold;">Date</th>
      <th align="center" style="font-weight: bold;">Time</th>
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
                $THE_MY_DATE=$row["my_date"];
                $THE_CUSTOM_TIME=$row["custom_time"];


      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$THE_PRODUCT_NAME.'</td>
      <td >'.$THE_SELLING_PRICE.'</td>
      <td >'.$THE_QTY.'</td>
      <td align="right">'.number_format($THE_TOTAL,2).'</td>
      <td >'.$THE_MY_DATE.'</td>
      <td >'.$THE_CUSTOM_TIME.'</td>
    </tr>
    

    
  </tbody>
</table>
                          ';  
                        }
                      
       
   
      return $output;  
 }




  function fetch_expenses(){
  require("../db_conn/db.php");
 global $txtStartDate;
    global $txtStopDate;
    $MY_STATUSS="UNPAID";
    $MY_MPESA_PAYMENT="BANK";
    $output = ''; 

      
       
         $query = "SELECT * FROM expenses WHERE my_date >= DATE(NOW()) + INTERVAL -364 DAY  ORDER BY id ASC ";
        
        $result = mysqli_query($conn, $query);

        $output .= '

          <h4 style="background-color:black;color:white;">EXPENSES</h4>
        ';

$output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
  <thead>

    <tr >
      <th align="center" style="font-weight: bold;">Expense</th>
      <th align="center" style="font-weight: bold;">Amount</th>
     
    </tr>
  </thead>
</table>
                 '; 

    while($row = mysqli_fetch_array($result))
    {

                $NAME=$row["name"];
                $AMOUNT=$row["amount"];
               

      $output .= '


<table cellspacing="0.2" cellpadding="1" border="0.2">
  
  <tbody>
    <tr>
      <td >'.$NAME.'</td>
      <td >'.$AMOUNT.'</td>
     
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
     // $content .= header_data();
      $content .= fetch_data();
     $content .= fetch_cash_sales();
      $content .= '  
      <br>
      ';
     $content .= fetch_mpesa_sales(); 
       $content .= '  
      <br>
      ';
     $content .= fetch_bank_sales(); 
     $content .= '  
      <br>
      ';
     $content .= fetch_multipayment_sales(); 
      $content .= '  
      <br>
      ';
      $content .= fetch_paid_deliveries();  
       $content .= '  
      <br>
      ';
      $content .= fetch_unpaid_deliveries(); 
       $content .= '  
      <br>
      ';
      $content .= fetch_expenses();  
      
    
       $content .= '  
      <br><br> <br>
      ';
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




