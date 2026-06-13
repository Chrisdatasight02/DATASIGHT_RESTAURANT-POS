<?php 



function header_logo(){
  require("db_conn/db.php");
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
                  $BOX_NUMBER= $row_header['box_number'];
                  $phone_NUMBER= $row_header['phone_number'];
                  $EMAIL= $row_header['email'];
                   $output_header .= '

                            <table cellspacing="0.2" cellpadding="1" >
                  <tbody>
                     <tr style="font-size: 12px">
                              <!-- PATIENT NAME -->
       <td style="font-weight: bold; width:150px;"><img src="../logo/damaspring.jpg" class="rounded-circle" style="width: 60px;" ><br/></td>
      <td style="width:290px;text-align: center;font-weight:bold;">'.$HEADINGS.'<br>'.$BOX_NUMBER.'<br>'.$phone_NUMBER.'<br>'.$EMAIL.'</td>
      <td style="font-weight: bold; width:100px"><img src="../logo/qr_code.png" style="width: 60px"></td>
      
    </tr>
  
   
 
                  </tbody>   
</table>
                 
              
                          ';
              }
            }

            return $output_header;
}








 function the_heading(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
  
     

        
      $output .= '




<h5>ALL FEE BALANCES</h5>


                          ';  
                      
     
      return $output;  
 }




  function the_heading1(){
  require("db_conn/db.php");
     $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
 ;
  
      $output = '';  
  
      $output .= '

<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>

  <tr>
<td><b style="color:red;font-weight:bolder;">NB: </b></td>


  </tr>

   <tr>

<td><b style="color:red;font-weight:bolder;">1. BACK-DATED SALES WILL NOT SHOW HERE UNTILL THEY ARE AUTHORIZED </b></td>

  </tr>

  <tr>

<td><b style="color:red;font-weight:bolder;">2. ONLY FULLY PAID DELIVERIES WILL SHOW HERE </b></td>

  </tr>

   <tr>

<td><b style="color:red;font-weight:bolder;">3. ONLY FULLY PAID LIPA MDOGO WILL SHOW HERE </b></td>

  </tr>

    <tr>

<td><b style="color:red;font-weight:bolder;">4. OTHER SHOPS SALES WILL SHOW HERE</b></td>

  </tr>
  
    <tr>
      
     
        
         
         <td><b>SALES REPORT FROM '.$START_DATE.'  TO '.$STOP_DATE.' </b></td>
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                      
     
      return $output;  
 }







  function the_heading2(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
  
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td><b>PRODUCT</b></td>
      <td><b>QTY</b></td>
      <td><b>BP</b></td>
      <td><b>SP</b></td>
       <td><b>TOTAL</b></td>
        <td><b>MODE</b></td>

        <td><b>STS</b></td>
         <td><b>DATE</b></td>
          
         
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                      
     
      return $output;  
 }






 function the_heading2b(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
  
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td><b>PRODUCT</b></td>
      <td><b>QTY</b></td>
      <td><b>BP</b></td>
      <td><b>SP</b></td>
       <td><b>TOTAL</b></td>
        <td><b>MODE</b></td>

       
         <td><b>DATE</b></td>
          
         
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                      
     
      return $output;  
 }









 function the_heading_expenses(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
  
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td><b>Description</b></td>
      <td><b>Amount</b></td>
      <td><b>Date</b></td>
      <td><b>Posted By</b></td>
       
    </tr>
    
  </tbody> 
</table>


                          ';  
                      
     
      return $output;  
 }








 function the_heading_suppliers(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
  
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td><b>Name</b></td>
      <td><b>Amount</b></td>
      <td><b>Mode</b></td>
      <td><b>Date</b></td>
      <td><b>Posted By</b></td>
       
    </tr>
    
  </tbody> 
</table>


                          ';  
                      
     
      return $output;  
 }


















function fetch_data() {
  require("db_conn/db.php");

  $output = '';  
  $MY_STATUS="NO";
  $MY_BILL_STATUS="PAID";

  $START_DATE=$_GET['START_DATE'];
  $STOP_DATE=$_GET['STOP_DATE'];


  
  // SQL to fetch all records between the given date range
  $sql = "SELECT * FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND bill_status='".$MY_BILL_STATUS."' ORDER BY id DESC";
  
  $result = mysqli_query($conn, $sql);
  
  // Fetch all rows into an array
  $all_records = [];
  while ($row = mysqli_fetch_array($result)) {
    $all_records[] = $row;
  }
  
  // Calculate the 20% of the total records
  $total_records = count($all_records);
  $records_to_show = ceil($total_records * 0.10); // 20% of total records
  
  // Shuffle the array randomly
  //shuffle($all_records);
  
  // Select the first 20% of records
  $selected_records = array_slice($all_records, 0, $records_to_show);

  // Initialize the grand total
  $grand_total = 0;

  // Display the selected records and calculate the grand total
  foreach ($selected_records as $row) {
    $product_name = $row["product_name"];
    $qty = $row["qty"];
    $total = $row["total"];
    $selling_price = $row["selling_price"];
    $buying_price = $row["buying_price"];
    $payment_mode = $row["payment_mode"];
    $my_date = $row["my_date"];
    $status = $row["status"];

    // Add to the grand total
    $grand_total += $total;

    $output .= '
      <table cellspacing="0.2" cellpadding="1" border="0.2">
        <tbody>
          <tr>
            <td>'.$product_name.'</td>
            <td>'.number_format($qty).'</td>
            <td>'.number_format($buying_price).'</td>
            <td>'.number_format($selling_price).'</td>
            <td>'.number_format($total).'</td>
            <td>'.$payment_mode.'</td>
            <td>'.$status.'</td>
            <td>'.$my_date.'</td>
          </tr>
        </tbody> 
      </table>';
  }

  // Add the grand total at the end
  $output .= '<p><strong> Total: </strong>' . number_format($grand_total) . '</p>';

  return $output;  
}




 function fetch_data_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $MY_BILL_STATUS="PAID";
       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(total) AS my_tot,SUM(cost_price_total) AS THE_cost_price_total FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND bill_status='".$MY_BILL_STATUS."' ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
       $THE_COST_PRICE_TOTAL=$row["THE_cost_price_total"];
       $PROFIT_MARGIN=(float)$MY_TOT - (float)$THE_COST_PRICE_TOTAL;
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL SALES '.number_format($MY_TOT).'</td>
       <td>TOTAL COST '.number_format($THE_COST_PRICE_TOTAL).'</td>
       <td>MARGIN '.number_format($PROFIT_MARGIN).'</td>
     
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }






function fetch_other_shops(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="OTHER_SHOPS";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND status='".$WHICH_SALE."'   ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $product_name=$row["product_name"];
      $qty=$row["qty"];
      $total=$row["total"];
       $selling_price=$row["selling_price"];
       $buying_price=$row["buying_price"];
       $the_status=$row["status"];
       $my_date=$row["my_date"];
        $status=$row["status"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$product_name.'</td>
      <td>'.number_format($qty).'</td>
        <td>'.number_format($buying_price).'</td>
        <td>'.number_format($selling_price).'</td>
        <td>'.number_format($total).'</td>
       <td>'.$the_status.'</td>
       <td>'.$my_date.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }








function fetch_other_shops_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="OTHER_SHOPS";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(total) AS my_tot,SUM(cost_price_total) AS my_cost_price_total FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND status='".$WHICH_SALE."'  ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
       $MY_COST_PRICE_TOTAL=$row["my_cost_price_total"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL SALES '.number_format($MY_TOT).'</td>
       <td>TOTAL COST '.number_format($MY_COST_PRICE_TOTAL).'</td>
      
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }



















 function fetch_deliveries(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="DELIVERY";
        $MY_BILL_STATUS2="UNPAID";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND payment_mode='".$WHICH_SALE."' AND bill_status='".$MY_BILL_STATUS2."'   ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $product_name=$row["product_name"];
      $qty=$row["qty"];
      $total=$row["total"];
       $selling_price=$row["selling_price"];
       $buying_price=$row["buying_price"];
       $payment_mode=$row["payment_mode"];
       $my_date=$row["my_date"];
        $status=$row["status"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$product_name.'</td>
      <td>'.number_format($qty).'</td>
        <td>'.number_format($buying_price).'</td>
        <td>'.number_format($selling_price).'</td>
        <td>'.number_format($total).'</td>
       <td>'.$payment_mode.'</td>

       <td>'.$my_date.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }








function fetch_deliveries_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="DELIVERY";
        $MY_BILL_STATUS2="UNPAID";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(total) AS my_tot FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND payment_mode='".$WHICH_SALE."' AND bill_status='".$MY_BILL_STATUS2."'  ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL</td>
      <td>'.number_format($MY_TOT).'</td>
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }











function fetch_mdogo(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="LIPA MDOGO";
        $MY_BILL_STATUS="UNPAID";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND payment_mode='".$WHICH_SALE."' AND bill_status='".$MY_BILL_STATUS."'   ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $product_name=$row["product_name"];
      $qty=$row["qty"];
      $total=$row["total"];
       $selling_price=$row["selling_price"];
       $buying_price=$row["buying_price"];
       $payment_mode=$row["payment_mode"];
       $my_date=$row["my_date"];
        $status=$row["status"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$product_name.'</td>
      <td>'.number_format($qty).'</td>
        <td>'.number_format($buying_price).'</td>
        <td>'.number_format($selling_price).'</td>
        <td>'.number_format($total).'</td>
       <td>'.$payment_mode.'</td>
       <td>'.$my_date.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }










function fetch_mdogo_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
       $MY_BILL_STATUS="UNPAID";
        $WHICH_SALE="LIPA MDOGO";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(total) AS my_tot ,SUM(cost_price_total) AS my_cost_price_total FROM sales_item WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND back_dated='".$MY_STATUS."' AND payment_mode='".$WHICH_SALE."' AND bill_status='".$MY_BILL_STATUS."'  ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
       $MY_COST_PRICE_TOTAL=$row["my_cost_price_total"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL SALES '.number_format($MY_TOT).'</td>
      <td>TOTAL COST '.number_format($MY_COST_PRICE_TOTAL).'</td>
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }










function fetch_expenses(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="LIPA MDOGO";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM expenses WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."'  ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $the_name=$row["name"];
      $the_amount=$row["amount"];
       $my_date=$row["my_date"];
        $posted_by=$row["posted_by"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$the_name.'</td>
        <td>'.number_format($the_amount).'</td>
       <td>'.$my_date.'</td>
       <td>'.$posted_by.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }










function fetch_suppliers(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="LIPA MDOGO";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM n_payments WHERE payment_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND transaction_model='".$WHICH_SALE."' ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $the_name=$row["client_name"];
      $the_amount=$row["the_amount"];
       $my_date=$row["payment_date"];
        $my_mode=$row["payment_mode"];
        $posted_by=$row["posted_by"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$the_name.'</td>
        <td>'.number_format($the_amount).'</td>
       <td>'.$my_date.'</td>
        <td>'.$my_mode.'</td>
       <td>'.$posted_by.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }

























function fetch_expenses_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
       

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(amount) AS my_tot FROM expenses WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."'   ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL</td>
      <td>'.number_format($MY_TOT).'</td>
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }











function fetch_suppliers_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_MODEL="LIPA MDOGO";
       

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(the_amount) AS my_tot FROM n_payments WHERE payment_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."' AND transaction_model='".$MY_MODEL."'  ";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL</td>
      <td>'.number_format($MY_TOT).'</td>
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }






















function fetch_loses(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
        $WHICH_SALE="LIPA MDOGO";

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT * FROM loses WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."'  ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $the_name=$row["name"];
      $the_amount=$row["amount"];
       $my_date=$row["my_date"];
        $posted_by=$row["posted_by"];

      

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr>
      
      <td>'.$the_name.'</td>
        <td>'.number_format($the_amount).'</td>
       <td>'.$my_date.'</td>
       <td>'.$posted_by.'</td>
      
       
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }







function fetch_loses_totals(){
  require("db_conn/db.php");
 //$FEE_PRIMARY_KEY=$_GET['fee_primary_key'];
  
      $output = '';  
       $COUNTER=1;
       $MY_STATUS="NO";
       

       $START_DATE=$_GET['START_DATE'];
        $STOP_DATE=$_GET['STOP_DATE'];
       
      $sql = "SELECT SUM(amount) AS my_tot FROM loses WHERE my_date BETWEEN '".$START_DATE."' AND '".$STOP_DATE."'   ORDER BY id DESC";
     
               $result=mysqli_query($conn,$sql);
      while($row = mysqli_fetch_array($result)){
      $MY_TOT=$row["my_tot"];
     

        
      $output .= '




<table cellspacing="0.2" cellpadding="1" border="0.2">
               
  <tbody>
  
    <tr style="font-weight:bolder;">
      
      <td>TOTAL</td>
      <td>'.number_format($MY_TOT).'</td>
      
       
     
      
    </tr>
    
  </tbody> 
</table>


                          ';  
                        }
                      
      
   
      return $output;  
 }









require_once('tcpdf/tcpdf.php');  
      $obj_pdf = new TCPDF('p', 'mm', 'A4', true, 'UTF-8', false);  
      $obj_pdf->SetCreator(PDF_CREATOR);  
      $obj_pdf->SetTitle("SALES REPORT");  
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
      // Set font: Family => 'helvetica', Style => 'B' (bold), Size => 16
$obj_pdf->SetFont('helvetica', 'B', 6);
      $content = '';  
      

      
    
      $content .= header_logo();
      // $content .= the_heading();
        $content .= the_heading1();
         $content .= the_heading2();
     $content .= fetch_data();
     //$content .= fetch_data_totals();
    
      //   $content .= "<br>";
      //    $content .= "<br>";
      //    $content .= "<br>";
      //     $content .= "<b>UNPAID DELIVERIES</b>";
      //     $content .= "<br>";
      //      $content .= the_heading2b();
      //    $content .= fetch_deliveries();
      // $content .= fetch_deliveries_totals(); 





      //   $content .= "<br>";
      //    $content .= "<br>";
      //   $content .= "<br>";
      //    $content .= "<b>OTHER SHOPS SALES</b>";
      //     $content .= "<br>";
      //      $content .= the_heading2();
      // $content .= fetch_other_shops(); 
      // $content .= fetch_other_shops_totals();
    



   //   $content .= "<br>";
    //     $content .= "<br>";
    //    $content .= "<br>";
        // $content .= "<b>LIPA MDOGO</b>";
        //  $content .= "<br>";
        //   $content .= the_heading2();
      //$content .= fetch_mdogo(); 
     // $content .= fetch_mdogo_totals();



      //  $content .= "<br>";
      //    $content .= "<br>";
      //   $content .= "<br>";
      //    $content .= "<b>EXPENSES</b>";
      //     $content .= "<br>";
      //      $content .= the_heading_expenses();
      // $content .= fetch_expenses(); 
      // $content .= fetch_expenses_totals(); 




  //     $content .= "<br>";
      //    $content .= "<br>";
      //   $content .= "<br>";
      //    $content .= "<b>SUPPLIERS PAYMENTS</b>";
      //     $content .= "<br>";
      //      $content .= the_heading_suppliers();
      // $content .= fetch_suppliers(); 
      // $content .= fetch_suppliers_totals(); 






      //  $content .= "<br>";
      //    $content .= "<br>";
      //   $content .= "<br>";
      //    $content .= "<b>LOSES</b>";
      //     $content .= "<br>";
      //      $content .= the_heading_expenses();
      // $content .= fetch_loses(); 
      // $content .= fetch_loses_totals(); 

      
     



     //  $content .= "<br>";
     //    $content .= "<br>";
     //     $content .= "<br>";
     //     $content .= "<b>LIPA MDOGO</b>";
     //     $content .= "<br>";
     //      $content .= the_heading3();
     // $content .= fetch_data_mdogo(); 
     // $content .= total_mdogo();
     
     
    
      
      $obj_pdf->writeHTML($content);  
      $obj_pdf->Output('SALES REPORT.pdf', 'I');  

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




