<?php
include("../db_conn/db.php");


date_default_timezone_set('Africa/Nairobi');
        $custom_date=date("Y-m-d"); //DATE
        $custom_time=date("h:i A"); //TIME


//CHECK IF THE SHIT EXISTS
$sql="SELECT * FROM  shifts_tracking WHERE shift_date='".$custom_date."' ";
$result = mysqli_query($conn, $sql); 
if($result->num_rows === 0){


   
 $inserting="INSERT INTO shifts_tracking(shift_date,shift_time) VALUES('".$custom_date."','".$custom_time."')";
 mysqli_query($conn,$inserting);


 $get_last_id="SELECT id FROM shifts_tracking ORDER BY id DESC LIMIT 1";
 $the_shift_last_id=mysqli_query($conn,$get_last_id);
$fetched_shift_id=mysqli_fetch_array($the_shift_last_id);
$my_shift_id=$fetched_shift_id['id'];

 //get the stock
 $the_stock="SELECT * FROM product";
 $the_stock_rows=mysqli_query($conn,$the_stock);
 while($row_stock_posting = mysqli_fetch_array($the_stock_rows)){
       
      $the_product_id= $row_stock_posting['id'];
       $the_product_name= $row_stock_posting['product_name'];
       $price_retail= $row_stock_posting['price_retail'];
          $price_cost=$row_stock_posting['price_cost'];
          $quantity=$row_stock_posting['quantity'];
          $last_price=$row_stock_posting['last_price'];
           $bar_code=$row_stock_posting['bar_code'];

        $insert_to_opening_stock="INSERT INTO opening_stock (product_primary_key,product_name,price_retail,price_cost,quantity,last_price,bar_code,shift_id ) VALUES ('".$the_product_id."','".$the_product_name."','".$price_retail."','".$price_cost."','".$quantity."','".$last_price."','".$bar_code."','".$my_shift_id."')";

//         if (!mysqli_query($conn, $insert_to_opening_stock)) {
//     echo "Error: " . mysqli_error($conn);
// }
          mysqli_query($conn,$insert_to_opening_stock);
 }

  echo "<center>SHIFT STARTED SUCCESSFULLY</center>";
 }


?>

<html>
<head>
	<title></title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<!-- Jquery -->
	<script src="../libs/jquery/jquery.js"></script>
	<!--    Bootstrap -->
	<link rel="stylesheet" type="text/css" href="../libs/bootstrap/dist/css/bootstrap.min.css">
	<script src="../libs/bootstrap/dist/js/bootstrap.min.js"></script>
	<!--    <link rel="stylesheet" type="text/css" href="../libs/bootstrap-4.5.3-dist/css/bootstrap.min.css">-->
	<!--    <script src="../libs/bootstrap-4.5.3-dist/js/bootstrap.min.js"></script>-->

	<!-- Jquery Confirm-->
	<link rel="stylesheet" type="text/css" href="../libs/jquery confirm/css/jquery-confirm.css">
	<script src="../libs/jquery confirm/js/jquery-confirm.js"></script>

	<!--    DataTables-->
	<link rel="stylesheet" type="text/css" href="../libs/dataTables/DataTables-1.10.22/css/jquery.dataTables.min.css">
	<script src="../libs/dataTables/DataTables-1.10.22/js/jquery.dataTables.min.js"></script>

	<link rel="stylesheet" type="text/css" href="style.css">


</head>
<body style="background-color: green;"  class="header" >



	<br>
 <div    style="background-color: greenyellow;color: black;font-weight: bolder;border-radius: 20px;height:30px;font-size: 20px;">
		<marquee>THANK YOU FOR DINNING WITH US. WELOME AGAIN. </marquee>
	    </div>
	    <br>
<div  align="center"  >

	

	
<img src="../logo/logo50.jpg" style="width: 290px;height: 200px;border: 2px solid brown;border-radius: 25px ;" >
		
		
</div>




  <div class="d-flex" id="wrapper">


<div class="container" style="display: flex;justify-content: center">
	<div/>
		
	<form method="post">

  	
	               
		<div class="form-group">
			<label for="text">User Name:</label>
			<input type="text" class="form-control" placeholder="username" id="username" style="width: 300px"  >
		</div>
		<div class="form-group">
			<label for="pwd">Password:</label>
			<input type="password" class="form-control" placeholder="Enter password" id="pwd" style="width: 300px">
		</div>
        <div class="form-group" >
            <label>Role</label>
            <select class="form-control" id="group" name="group">
            <option value="waiter" style="font-weight: bolder;"><b>WAITER</b></option>-->
             <option value="Cashier" style="font-weight: bolder;"><b>CASHIER</b></option>-->
              <option value="Cashier" style="font-weight: bolder;"><b>SUPERVISOR</b></option>-->
              <option value="Admin" style="font-weight: bolder;"><b>ADMIN</b></option>
            </select>
        </div>
        <br><br>

		<center><input type="button" class="btn btn-primary" id="ok" value="LOGIN"  /></center>
	</form>
	</div>


</div>

</body>

</html>

<script>
	$(document).ready(function () {
		$("#ok").click(function () {
			var uname=$("#username").val();
			var pass=$("#pwd").val();
			var GROUP=$("#group").val();
			$.ajax({
				url: "../processing/login.php",
				method: "post",
				data: {username_variable:uname,password_variable:pass,member:GROUP},
				dataType: "text",
				success: function (data) {
				    console.log(data);
			 if (data=="CASHIER"){
                       window.location.href = "../selling.php";
                   }
                    else if(data=="ADMIN"){
                       window.location.href = "../product.php";
                    }
                     else if(data=="WAITER"){
                       window.location.href = "../order_form.php";
                    }

                    else if(data=="SUPERVISOR"){
                       window.location.href = "../order_form.php";
                    }
				    else {
                        //window.location.href = "../pages/print.php";
				        //console.log("no login info");
                        $.alert({
                            title:'Sorry !',
                            content: 'Invalid username or passoword!!',
                            type:'red',
                            autoClose:'ok|3000'
                        });
                    }

				}
			});
		});

	});
</script>


 <script>

$(document).ready(function(){




$(document).on('click', '#link_admin', function(e){
e.preventDefault();

 window.location.href = "https://kevsoftsolutions.co.ke/BUSIA_POS_ADMIN/login/";


   });





$(document).on('click', '#link_cashier', function(e){
e.preventDefault();

 window.location.href = "https://kevsoftsolutions.co.ke/BUSIA_CASHIER/login/login.php";


   });


$(document).on('click', '#link_accounts', function(e){
e.preventDefault();

 window.location.href = "https://kevsoftsolutions.co.ke/BUSIA_ACCOUNTANT/login/index.php";


   });
   
   $(document).on('click', '#link_store', function(e){
e.preventDefault();

 window.location.href = "https://kevsoftsolutions.co.ke/BUSIA_STORE/login/index.php";


   });





    });
  </script></body></html>


