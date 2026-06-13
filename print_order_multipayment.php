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
                        <h5><b>PIN: </b></h5>
                         <h5><b>PAY BILL: </b></h5>
                         <h5><b>ACC/NO: </b></h5>
                        <H5>*********CUSTOMER INVOICE*********</H5>
                        <br>
                        
					</div>


						<?php 
							 $x=1;


							 $query_three="SELECT * FROM orders_multipayment WHERE id='".$lastInsertId."'";
							 $my_rows_three=mysqli_query($conn,$query_three);
							 while($row_three=mysqli_fetch_array($my_rows_three)){
							 		$customer_=$row_three['customer'];
							 }

							 $query_two="SELECT * FROM orders_statement_multipayment WHERE tracking_id='".$lastInsertId."'";
							 $my_rows_two=mysqli_query($conn,$query_two);
							  while($row_two=mysqli_fetch_array($my_rows_two)){
							  	
							  	$name=$row_two['initial_amount'];
							  	$amount=$row_two['cash'];
							  	$amount=$row_two['mpesa'];
							  	$deposit=$row_two['balance'];
							  
							  	$PAYMENT_MODE=$row_two['my_date'];
							  	
							 ?>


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
						Receipt No <b><?php echo $lastInsertId; ?></b>
					</div>

					<div align="right">
						Customer Name <b><?php echo $customer_; ?></b>
					</div>
					

					<table class="table table-responsive">
						<thead>

							<tr>
								<td class="text-align:center"><b>No</b></td>
                                <td class="text-align:center"><b>Initial Amount</b></td>
                                <td class="text-align:center"><b>Cash</b></td>
                                <td class="text-align:center"><b>Mpesa</b></td>
                                <td class="text-align:center"><b>Balance</b></td>
                               
                                <td class="text-align:center"><b>Date</b></td>
							</tr>
						        
						</thead>


							<?php 
							 $x=1;
							 $query_two="SELECT * FROM orders_statement_multipayment WHERE tracking_id='".$lastInsertId."'";
                             $my_rows_two=mysqli_query($conn,$query_two);
                              while($row_two=mysqli_fetch_array($my_rows_two)){


							 ?>

						<tr>

								<td class="text-align:center"><?php echo $x; ?></td>
                                <td class="text-align:left"><?php echo $row_two['initial_amount'] ?></td>
                                
                                <td class="text-align:center"><?php echo number_format($row_two['cash'])?></td>
                                <td class="text-align:center"><?php echo number_format($row_two['mpesa'])?></td>
                                <td class="text-align:center"><?php echo number_format($row_two['balance']) ?></td>
                                
                                <td class="text-align:center"><?php echo $row_two['my_date']?></td>
						</tr>

						       <?php $x++; } ?>

					</table>
                    
                    <br>
					
				 <div align="center" style="font: bolder;">
                        Customer Name: <b><?php echo $customer_ ?></b>
                    </div>

					<?php $x++; } ?>
                    <br>

                 
                  
                    
                   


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
		window.location.href='orders.php';
	}

   //  window.location.href='selling.php';
</script>
                             



</body>
</html>



