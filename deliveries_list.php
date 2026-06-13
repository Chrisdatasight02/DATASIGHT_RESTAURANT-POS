<?php
session_start();
include("db_conn/db.php");

//CHECK THE SESSION
//include("check_session_script_header/check_session.php");

$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];


if ( (!isset($_SESSION['userNameId'])) && (!isset($_SESSION['userName'])) && (!isset($_SESSION['userRole'])) || $MY_CKECKS != $MY_ROLE) {
  header("Location: login/index.php");
}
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








<div class="container-fluid">
    <div class="container text-right">
        <p><b>Welcome : <?php echo $_SESSION['userName']?></b></p>
    </div>
    
    <!-- Button trigger modal -->


<!--EDIT/ADD PRODUCT MODAL-->

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title btn-primary" id="exampleModalLabel" >Modal title</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: red;font: bolder">Expense</label>
                                <input type="text" class="form-control" id="expenseName" name="expenseName" placeholder="Expense Name" required="true">
                                
                           
                        
                        
                            
                                <label style="display: none;">Expense Id</label>
                                <input type="number" class="form-control" id="expense_id" name="expense_id" placeholder="Expense Id" required="true"style="display: none;" readonly>
                                
                            
                        

                    
                                <label style="color: red;font: bolder">Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="Amount" required="true">
                                
                            
                    
               
            </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-primary" id="save">Save</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->


<div class="container">
  <h4>Deliveries</h4>
</div>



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

</div>



   
<br><br><br>

  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-primary">  
                                    <th >Date</th> 
                                    <th >Total</th>
                                    <th >Client</th>  
                                     
                                      
                                    
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                  if(isset($_POST['search'])){
        $txtStartDate=$_POST['startDate'];
        $txtStopDate=$_POST['stopDate'];
        $SHOP=$_POST['my_shop'];
                                 
                $Delivery="Delivery";
                 $query = "SELECT * FROM sales_delivery WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["my_date"]; ?></td>
                                    <td><?php echo $row["receipt_total"]; ?></td>
                                    <td><?php echo $row["client_name"]; ?></td>

 

                                    
                                    
                                    
                               </tr>  
                               <?php 

                               }  
                             }
                                mysqli_close($conn);
                               ?>
                             
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
                          </div>
      
    </div>



</div>


</body>

</html>

<script src="https://cdn.datatables.net/1.11.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.0.0/js/buttons.print.min.js"></script>
  
 
  <script>

$(document).ready(function(){
    
       
       //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
 $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


 //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS END***************************************
//*****************************************************************************************

// Datatables initialization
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
    // Datatables initialization End

    // calculate_stock_value();
    
    
    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New Expense").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });

    $('#save').click(function(){

      if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Expense is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
      else if($('#amount').val().trim()==""){
        $('#amount').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Amount is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

     
      else{
            $.ajax({
                url:"processing/add_expense.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="Expense Added!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|1000'
            });



                      
                      // resetting();

                }
            });

  }

    });




$(document).on('click', '.reprint', function(){
    var x = $(this).attr("id");

     window.location = "reprint_delivery.php?Last_Insert_Id=" + x;

  });





$(document).on('click', '#update', function(){

    if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'Expense is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#amount').val().trim()==""){
        $('#amount').val("");
        $.alert({
            title:'Sorry !',
            content: 'Amount is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

 
      else{
     $.ajax({
        url:"processing/update_expense.php",
        method: "post",
        data:$('form').serialize(),
        dataType: "text",
        success: function(data){
console.log(data);
          var x="Updated successfully!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|2000'
            });
                      
                  

                  $('#save').show();
                        $('#update').hide();
                        $('#add_quantity').hide();
                       location.reload();
        }
      });
    }
  });




  $(document).on('click', '.deleteHandler', function(){
var expense_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to delete?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/delete_expense.php",
                method: "post",
                data:{expense_id:expense_id},  
                dataType:"text",
                success:function(data){
                    location.reload();
                  
                    // resetting();
                    $('#save').show();
                    $('#update').hide();
                    

                }
            });

        },
        no:function(){

        }
      }

    });
    
    
  });


$('#reset').click(function(){
            location.reload();
                  
                    $('#save').text("Save");
                    $('#save').show();
                    $('#update').hide();
                   
                    

});


function calculate_stock_value(){

            $.ajax({
                url:"processing/stock_value.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
               console.log(data);
               
             // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
                const numberFormatter=new Intl.NumberFormat('en-us',{
                    style:'currency',
                    currency:'KES',
                });
              document.getElementById("val").innerHTML = "Stock Value = " + numberFormatter.format(data);
                // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED END

                }
            });


            
            
}

 
 // Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });


    });
  </script>