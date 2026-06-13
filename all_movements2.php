<?php
session_start();
include("db_conn/db.php");


 
$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];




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










      <!-- *************************BODY********************************************************************-->
<!--<marquee behavior="scroll" direction="left"><h3>Susan's Requests are still not fully processed by lab for OP NO 2812- MARY KALENJI KARAU.</h3></marquee>-->
      <!--<h4 style="text-align: center;padding-left: 15px;font-family: inherit;color: blue"><b>Doctor Dashboard</b></h4>-->
     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container">  

</div>
<br>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
     
      <div class="modal-body">



             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: blue;font-weight:bolder">Product Name</label>
                                <input type="text" class="form-control" id="productName" name="productName" placeholder="Product Name" required="true">
                                
                           
                        
                        
                            
                                <label style="color: blue;font-weight:bolder">Product Id</label>
                                <input type="number" class="form-control" id="Product_id" name="Product_id" placeholder="Product Id" required="true"style="display: none;" readonly>
                                
                            
                        

                        
                            
                                <label style="color: blue;font-weight:bolder">Description</label>
                                <input type="text" class="form-control" id="productdescription" name="productdescription" placeholder="Product Description" value="N/A" >
                                
                        
                        



                    
                                <label style="color: blue;font-weight:bolder">Selling Price</label>
                                <input type="number" class="form-control" id="retailPrice" name="retailPrice" placeholder="Selling Price" required="true" value="200">
                                
                            
                    


                        
                            
                                <label style="color: blue;font-weight:bolder">Buying Price</label>
                                <input type="number" class="form-control" id="costPrice" name="costPrice" placeholder="Buying Price" required="true" value="100">
                                
                            
                        

                        
                              <div>
                                <label style="color: red;font: bolder">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" placeholder="Quantity" required="true" value="500">
                                
                              </div>
                        

                        
                            
                                <label style="color: blue;font-weight:bolder">Last Price</label>
                                <input type="number" class="form-control" id="last_price" name="last_price" placeholder="Last Price" required="true" value="0">

                                 <label style="color: blue;font-weight:bolder">Bar Code</label>
                                <input type="text" class="form-control" id="barcode" name="barcode" placeholder="Bar Code" required="true" value="00">
                               
                            
                        

                        
                            
                 

               
            </form>
        
    
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-success" id="update" style="display: none;">Update</button>
        <button type="button" class="btn btn-success" id="save">Save</button>
      </div>
    </div>
  </div>
</div>
<!--EDIT/ADD PRODUCT MODAL-->

 <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-success">  
                                   <th >Product</th>
    
                                     <th >Action</th>
                                     <th>Action</th>     
                               </tr>

                               </thead>
                               <tbody>   
                                
                                <?php
    


    // if(isset($_POST['search'])){
    //     $txtStartDate=$_POST['startDate'];
    //     $txtStopDate=$_POST['stopDate'];
        $MY_STATUSS="PAID";

     $query = "SELECT product_name,COUNT(*) as amount,product_primary_key FROM sales_item GROUP BY product_name ORDER BY 2 DESC";

    //$query = "SELECT * FROM expenses WHERE my_date BETWEEN '$txtStartDate' AND '$txtStopDate' ORDER BY my_date DESC ";
        //$query = 'SELECT * FROM sales_item where my_date BETWEEN "$txtStartDate" AND "$txtStopDate"';

        $result = mysqli_query($conn, $query);


    while($row = mysqli_fetch_array($result))
    {
        ?>
        <tr>
           <td><?php echo $row["product_name"]; ?></td>
          
           
            <td><input type="button" name="delete" value="More" id="<?php echo $row["product_primary_key"]; ?>" class="btn btn-dark btn-sm EditHandler2" /></td> 

             <td ><input type="button" name="delete" value="Delete" id="<?php echo $row["product_primary_key"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    



            
            
            
        </tr>
        <?php
    }

     

        

        

  //  }
    //echo $result_two;
    ?>
                             
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
                          </div>
      
    </div>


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
 $("#mytable").DataTable();
 
//  $("#mytable").DataTable({
//         dom: 'Bfrtip',
//         buttons: [
//               {
//               extend:   'excelHtml5',
//               text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-dark'
//             },
//              {
//               extend:   'pdfHtml5',
//               text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-success'
//             },
//              {
//               extend:   'print',
//               text:     'Print&nbsp;<i class="fa fa-print"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-secondary'
//             },
//             {
//               extend:   'copyHtml5',
//               text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
//               titleAttr: 'Export to excell',
//               className:  'btn btn-info'
//             },
//         ],
//     });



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
         
        
            $.ajax({
                url:"processing/statement22.php",
                method:"POST",
                data:{
                    product_id:product_id,
                    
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