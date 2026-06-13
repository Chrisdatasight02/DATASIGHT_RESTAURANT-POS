	<?php

    include("db_conn/db.php");

$lastInsertId=$_GET['Last_Insert_Id'];
	

 ?>





<!DOCTYPE html>
<html>
<head>
	<title></title>
    <!-- Jquery -->
    <script src="libs/jquery/jquery.js"></script>
    <!--    Bootstrap -->
    <link rel="stylesheet" type="text/css" href="libs/bootstrap/dist/css/bootstrap.min.css">
    <script src="libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!--    <link rel="stylesheet" type="text/css" href="../libs/bootstrap-4.5.3-dist/css/bootstrap.min.css">-->
    <!--    <script src="../libs/bootstrap-4.5.3-dist/js/bootstrap.min.js"></script>-->

    <!-- Jquery Confirm-->
    <link rel="stylesheet" type="text/css" href="libs/jquery confirm/css/jquery-confirm.css">
    <script src="libs/jquery confirm/js/jquery-confirm.js"></script>

    <!--    DataTables-->
    <link rel="stylesheet" type="text/css" href="libs/dataTables/DataTables-1.10.22/css/jquery.dataTables.min.css">
    <script src="libs/dataTables/DataTables-1.10.22/js/jquery.dataTables.min.js"></script>

	<style type="text/css">
		@media print
		{
			.button{
				display: none;
			}
		}
		@media print{
			@page{
				margin-top: 0;
				margin-bottom: 0;
			}
			body{
				padding-top: 2px;
				padding-bottom: 5px;
			}
		}
	</style>
	

</head>
<body style="background-color: #f9f9f9">



	<div class="container">
		<div class="row">
			<div class="col-xs-12">
				<div class="print" style="width: 88mm;background: white;padding: 5px;margin: 0 auto;text-align: center;">
					<div align="center">
						
                       
                         <h5><b>DATASIGHT SOLUTIONS</b></h5>
                         
                          <h5><b>Cell: +254715229634</b></h5>
                        <h5><b> PIN: </b></h5>
                         <h5><b>PAY BILL: </b></h5>
                         <h5><b>ACC/NO: </b></h5>
                        <H5>*********ORIGINAL RECEIPT*********</H5>
                        <br>
                        
					</div>
					<div align="left">
						<?php
						date_default_timezone_set('Africa/Nairobi');
                                    //$custom_date=date("Y-m-d"); //DATE
                                    //$custom_time=date("h:i A"); //TIME
                        ?>
						Date: <b><?php echo date("Y/m/d") ?></b>
						Time: <b><?php echo date("h:i A") ?></b>
					</div>
					<?php 
							 $x=1;
							 $query_two="SELECT * FROM sales_delivery WHERE id='".$lastInsertId."'";
							 $my_rows_two=mysqli_query($conn,$query_two);
							  while($row_two=mysqli_fetch_array($my_rows_two)){
							  	
							  	$CLIENT_NAME=$row_two['client_name'];
							  

							 ?>	
					<div align="left">
						Client Name: <b><?php echo $CLIENT_NAME; ?></b>	
					</div>
				<?php } ?>
					<div align="right">
						Delivery No <b><?php echo $lastInsertId; ?></b>
					</div>

					<table class="table table-responsive">
						<thead>

							<tr>
								<td class="text-align:center"><b>No</b></td>
								<td class="text-align:center"><b>Name</b></td>
								<td class="text-align:center"><b>QTY</b></td>
								<td class="text-align:center"><b>Price</b></td>
								<td class="text-align:center"><b>Total</b></td>
							</tr>
						        
						</thead>


							<?php 
							 $x=1;
							 $query="SELECT * FROM sales_item_delivery WHERE purchase_id='".$lastInsertId."'";
							 $my_rows=mysqli_query($conn,$query);
							  while($row=mysqli_fetch_array($my_rows)){
							  	


							 ?>

						<tr>

								<td class="text-align:center"><?php echo $x; ?></td>
								<td class="text-align:left"><?php echo $row['product_name'] ?></td>
								<td class="text-align:center"><?php echo $row['qty'] ?></td>
								<td class="text-align:center"><?php echo number_format($row['selling_price'],2)?></td>
								<td class="text-align:center"><?php echo number_format($row['total'],2) ?></td>
						</tr>

						       <?php $x++; } ?>

					</table>

					<?php 
							 $x=1;
							 $query_two="SELECT * FROM sales_delivery WHERE id='".$lastInsertId."'";
							 $my_rows_two=mysqli_query($conn,$query_two);
							  while($row_two=mysqli_fetch_array($my_rows_two)){
							  	
							  	$Grandtotal=$row_two['receipt_total'];
							  //	$pay=$row_two['amount_tendered'];
							  	//$change=$row_two['change_given'];
							  	$PAYMENT_MODE=$row_two['payment_mode'];

							 ?>

                    <div align="right">
                       <b> Receipt Total Ksh:  <?php echo number_format($Grandtotal,2) ?></b>
                    </div>
					

<!--  -->				<div align="right">
                        <b><?php echo "----------------------" ?></b>
                    </div>

                
                	 

                    
                    <br>
					<div align="center">
						Payment Mode: <b><?php echo $PAYMENT_MODE ?></b>
					</div>

					<?php $x++; } ?>
                    <br>

                    <div align="left">
                        Served By: <b><?php
           				  $query_search9="SELECT * FROM sales_item_delivery WHERE purchase_id='$lastInsertId'";
					        $result9 = mysqli_query($conn,$query_search9);

					        while ($row9 = mysqli_fetch_assoc($result9))
					        {
					        	$p=$row9['sold_by'];
					        	

					        }
					        echo "$p";
                        ?></b>
                    </div>
                  
                    <div align="center">
                    	<i>VAT INCLUSIVE</i>
                        <i>Goods once sold are not returnable</i>
                    </div>
                   


				</div>
				
			</div>
		</div>
	</div>
	

	

	
<script>
	myFunction();

	function myFunction(){
		window.print();
	}
	window.onafterprint=function(e){
		closePrintView();
	};
	
	function closePrintView(){
		window.location.href='delivery.php';
	}

   //  window.location.href='selling.php';
</script>
                             



</body>
</html>



