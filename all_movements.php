<?php
session_start();
include("db_conn/db.php");

//CHECK THE SESSION
//include("check_session_script_header/check_session.php");

// $MY_CKECKS=$_SESSION['userRole'];
// $MY_ROLE="ADMIN";

// $DOCTOR_NAME=$_SESSION['userName'];



?>

<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>DATASIGHT SOLUTIONS</title>


    <!-- CDN AND LOCAL LIBS -->
        <?php
        include("includes/cdn_links_and_local_libs.php");
        ?>  
    <!--CDN AND LOCAL LIBS END -->


</head>

<body>


  <div class="d-flex" id="wrapper">

    <!-- Sidebar -->
        <?php
        include("includes/side_bar.php");
        ?>  
    <!-- /#sidebar-END -->



    
    <div id="page-content-wrapper">
      
      <!-- NAV BAR -->
      <?php
        include("includes/nav_bar.php");
      ?> 

      <!-- NAV BAR END-->

     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container"> 


<div style="background-color: #d1d1e0;border-radius: 15px;">
<form method="post">
<div class="row">
    <div class="col-sm-3">
        <label><b>Start Date</b></label>
        <input type="date" name="startDate" class="form-control" style="width: 200px">&nbsp;&nbsp;&nbsp;
    </div>
    <div class="col-sm-3">
        <label><b>Stop Date</b></label>
        <input type="date" name="stopDate" class="form-control" style="width: 200px">
    </div>
    <select id="my_shop" name="my_shop" style="display: none;">
                <option value="Jubilee" style="font-weight: bolder;"><b>EARB</b></option>
               
    </select>
    <div class="col-sm-3">
        <label><b>Search</b></label><br>
        <input type="submit" class="btn btn-info" name="search" id="search" value="search">
    </div>


    <!-- <div class="col-sm-3">
        <label><b>Select</b></label><br>
        <select class="form-control">
            <option>Today</option>
        </select>
    </div> -->
    
</div>
</form>
<br>

</div>
<div class="container">
<table class="table table-bordered" id="#mytable">
    <thead>
    <tr style="background-color: #008000;color: #FFFFFF">
      
        <th >Product</th>
        <th >From</th>
        <th >To</th>
       
         <th >Action</th>
        

    </tr>

    </thead>
    <tbody id="my_data">
    <?php
    


    if(isset($_POST['search'])){
        $txtStartDate=$_POST['startDate'];
        $txtStopDate=$_POST['stopDate'];
        $MY_STATUSS="PAID";

     $query = "SELECT product_name,COUNT(*) as amount,product_primary_key FROM sales_item WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate'  GROUP BY product_name ORDER BY 2 DESC";

    //$query = "SELECT * FROM expenses WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' ORDER BY my_date DESC ";
        //$query = 'SELECT * FROM sales_item where my_date BETWEEN "$txtStartDate" AND "$txtStopDate"';

        $result = mysqli_query($conn, $query);


    while($row = mysqli_fetch_array($result))
    {
        ?>
        <tr>
           <td><?php echo $row["product_name"]; ?></td>
           <td><?php echo $txtStartDate; ?></td>
           <td><?php echo $txtStopDate; ?></td>
           
            <td><input type="button" name="delete" value="More" id="<?php echo $row["product_primary_key"]; ?>" class="btn btn-dark btn-sm EditHandler2" /></td> 
            
            
            
        </tr>
        <?php
    }

     

        

        

    }
    //echo $result_two;
    ?>
    </tbody>
</table>





  <div id="dataModal" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info">
              <h4 class="modal-title text-center" style="color: white;border-radius: 20px">Details</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                
            </div>
            <div class="modal-body" id="client_detail">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



</div>


</body>

</html>

<!-- <script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script> -->
  
 
  <script>


$(document).ready(function(){
    
    
       //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
// $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
// $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************
    
    
     $("#mytable").DataTable({
        dom: 'Bfrtip',
        buttons: [
               {
              extend:   'excelHtml5',
              text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-dark'
            },
             {
              extend:   'pdfHtml5',
              text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-success'
            },
             {
              extend:   'print',
              text:     'Print&nbsp;<i class="fa fa-print"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-secondary'
            },
            {
              extend:   'copyHtml5',
              text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
              titleAttr: 'Export to excell',
              className:  'btn btn-info'
            },
        ],
    });

     
 $(document).on('click', '.deleteHandler', function(){
var product_id = $(this).attr("id");
        $.confirm({
            title:'Please Confirm!',
            content:'Are you sure you want to Delete?',
            theme:'supervan',
            buttons:
            {
                yes:function(){

                    

        $.ajax({
                url:"processing/delete_expense2.php",
                method: "post",
                data:{product_id:product_id},  
                dataType:"text",
                success:function(data){
                    location.reload();
                    console.log(data)
                    // resetting();
                    // $('#save').show();
                    // $('#update').hide();
                    

                }
            });

                },
                no:function(){

                }
            }

        });
        
        
    });









$(document).on('click', '.EditHandler2', function(){
    
         var product_id = $(this).attr("id");
         var currow=$(this).closest('tr');
        var From=currow.find('td:eq(1)').text();
        var To=currow.find('td:eq(2)').text();
        
            $.ajax({
                url:"processing/statement2.php",
                method:"POST",
                data:{
                    product_id:product_id,
                     From:From,
                     To:To
            },
                success:function(data){
                    $('#client_detail').html("");
                    $('#client_detail').html(data);
                    $('#dataModal').modal('show');

                }
            });
    

  });





















$( "#Selected_option" ).change(function() {
            var selected_item = $(this).children("option:selected").val();
            console.log(selected_item);
            if (selected_item==="Today"){

                  $.ajax({
                url:"processing/today_expenses.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    // resetting();
                    // $('#save').show();
                    // $('#update').hide();
                    

                }
            });
            }else if(selected_item==="Yesterday"){
                  $.ajax({
                url:"processing/yesterday_expenses.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                    

                }
            });
            }else if(selected_item==="last 7 days"){
                  $.ajax({
                url:"processing/last_seven_days_expenses.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                 

                }
            });
            }else if(selected_item==="Last 30 Days"){
                  $.ajax({
                url:"processing/last_thirty_days_expenses.php",
                method: "post",
                dataType:"text",
                success:function(data){
                    
                    console.log(data);
                    $("#my_data").html("");
                    $("#my_data").html(data);
                    
                    

                }
            });
            }

        });









 
 // Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });


    });
  </script>