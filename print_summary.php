	<?php

    include("db_conn/db.php");
 $CASH_TRANSACTIONS=$_GET['CASH_TRANSACTIONS'];

$MPESA_TRANSACTIONS=$_GET['MPESA_TRANSACTIONS'];

$MULTI_PAYMENTS_TRANSACTIONS=$_GET['MULTI_PAYMENTS_TRANSACTIONS'];

$SALES_UNPAID_DELIVERIES=$_GET['SALES_UNPAID_DELIVERIES'];

$SALES_PAID_DELIVERIES=$_GET['SALES_PAID_DELIVERIES'];
$MY_TOTAL_SALES=$_GET['MY_TOTAL_SALES'];

$MY_TOTAL_EXPENSES=$_GET['MY_TOTAL_EXPENSES'];
$TOTAL_BANK=$_GET['TOTAL_BANK'];
//$MY_PROFIT_MARGIN=$_GET['MY_PROFIT_MARGIN'];

$MY_GROSS_PROFIT_MARGIN=$_GET['MY_GROSS_PROFIT_MARGIN'];
$MY_NET_PROFIT_MARGIN=$_GET['MY_NET_PROFIT_MARGIN'];
$MY_TOTAL_COST_PRICE=$_GET['MY_TOTAL_COST_PRICE'];


	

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
						
                       
                         <h5><b> DATASIGHT SOLUTIONS</b></h5>
                         
                          <h5><b>Cell: +254715229634</b></h5>
                        <h5><b>PIN: </b></h5>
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
					<div align="right">
						Summary Totals
					</div>

					<table class="table table-bordered" >
						
						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">CASH</td>
								<td class="text-align:right" style="text-align: right;"><?php echo $CASH_TRANSACTIONS; ?></td>
						</tr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">MPESA</td>
								<td class="text-align:right" style="text-align: right;"><?php echo $MPESA_TRANSACTIONS; ?></td>
						</tr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">BANK</td>
								<td class="text-align:right" style="text-align: right;"><?php echo $TOTAL_BANK; ?></td>
						</tr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">MULTI-PAYMENT</td>
								<td class="text-align:right" style="text-align: right;"><?php echo $MULTI_PAYMENTS_TRANSACTIONS; ?></td>
						</tr>

					


						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">TOTAL EXPENSES</td>
								<td class="text-align:right" style="text-align: right;"><?php echo $MY_TOTAL_EXPENSES; ?></td>
						</tr>
						<hr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">TOTAL SALES</td>
								<td class="text-align:right" style="font-weight: bolder;text-align: right;"><?php echo $MY_TOTAL_SALES; ?></td>
						</tr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">TOTAL COST PRICE</td>
								<td class="text-align:right" style="font-weight: bolder;text-align: right;"><?php echo $MY_TOTAL_COST_PRICE; ?></td>
						</tr>

						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">GROSS PROFIT </td>
								<td class="text-align:right" style="font-weight: bolder;text-align: right;"><?php echo $MY_GROSS_PROFIT_MARGIN; ?></td>
						</tr>
						<tr>

								<td class="text-align:left" style="font-weight: bolder;text-align: left">NET PROFIT </td>
								<td class="text-align:right" style="font-weight: bolder;text-align: right;"><?php echo $MY_NET_PROFIT_MARGIN; ?></td>
						</tr>

						
						

						     

					</table>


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
		window.top.close();
		//window.location.href='selling.php';
	}

   //  window.location.href='selling.php';
</script>
                             



</body>
</html>



