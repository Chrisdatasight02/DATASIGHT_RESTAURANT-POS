<?php
session_start();
include("db_conn/db.php");


 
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










      <!-- *************************BODY********************************************************************-->
<!--<marquee behavior="scroll" direction="left"><h3>Susan's Requests are still not fully processed by lab for OP NO 2812- MARY KALENJI KARAU.</h3></marquee>-->
      <!--<h4 style="text-align: center;padding-left: 15px;font-family: inherit;color: blue"><b>Doctor Dashboard</b></h4>-->
     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container">  
<button type="button" class="btn btn-success" data-toggle="modal" id="show_product_insert_form">
 Add New User
</button>
</div>
<br>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success" style="color: white" >
        <h4 class="modal-title" id="exampleModalLabel" >Add New User</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: green;font-weight:bolder">User Name</label>
                                <input type="text" class="form-control" id="UserName" name="UserName" placeholder="User Name" required="true" >
                                
                           
                        
                        
                            
                                <label style="color: green;font-weight:bolder;display: none;">ID</label>
                                <input type="number" class="form-control" id="id" name="id" placeholder="id" required="true" readonly style="display: none;">
                                
                            
                        

                        
                            
                                <label style="color: green;font-weight:bolder">Password</label>
                                <input type="text" class="form-control" id="password" name="password" placeholder="password" >
                                
                        
                        



                    
                                <label style="color: green;font-weight:bolder">Role</label><br>
                                <select class="form-control" id="role" name="role">
                                  <option>ADMIN</option>
                                  <option>CASHIER</option>
                                   <option>SUPERVISOR</option>
                                   <option>WAITER</option>
                                </select>
                               
                              
               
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
                                    <th >User Name</th> 
                                    <th >Role</th>  
                                    <th >Password</th>
                                    <th>Action</th>
                                    <th>Action</th>

                                      
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM login ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                 <td><?php echo $row["username"]; ?></td>
                                    <td><?php echo $row["role"]; ?></td>
                                    <td><?php echo $row["password"]; ?></td>
                                    <td><input type="button" name="edit" value="Edit" id="<?php echo $row["id"]; ?>" class="btn btn-success btn-sm  EditHandler" /></td>  

                                    <td ><input type="button" name="delete" value="Delete" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    
                                    
                                    
                               </tr>  
                               <?php 

                               }  
                               // mysqli_close($conn);
                               ?>
                             
                               </tbody> 
                          </table>
                          <br>
                          <div>
                         
                          </div>
      
    </div>
<!--  -->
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
// calculate_stock_value();


    //****************************************************************************************
//********************CALLING EXTERNAL SCRIPTS START***************************************
//*****************************************************************************************
         
  $.getScript( "autologout_script/autoLogOut.js" ); // Autologout after 30 mins
 $.getScript( "check_session_script/session_check.js" ); //checking session after every 10 seconds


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



    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New User").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });







     $('#save').click(function(){

      if ($('#UserName').val().trim()=="") {
        $('#UserName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'User Name is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
      else if($('#password').val().trim()==""){
        $('#password').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Password is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

      else if($('#role').val().trim()==""){
        $('#role').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Role is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }
     

      else{
            $.ajax({
                url:"processing_pos/add_user.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                 console.log(data);  
                   if (data=1) {
                    
                    var x="Product Added!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });


                    location.reload();
                      
               }       // resetting();

                }
            });

  }

    });







$(document).on('click', '.EditHandler', function(){
    var product_id = $(this).attr("id");

     $.ajax({
                url:"processing_pos/edit_user.php",
                method: "post",
                data:{product_id:product_id},  
                dataType:"json",
                success:function(data){
                    
                  $('#UserName').val(data.username).css('font-weight','bold');  
                    $('#password').val(data.password).css('font-weight','bold');
                    $('#id').val(data.id).css('font-weight','bold');


                    $('#role').val(data.role).css('font-weight','bold');
                    

                   // $('#quantity_adding').show();  //TO SHOW THE ADD QUANTITY FIELD
                    $('#save').hide();
                    $('#update').show();
                    $('#add_quantity').show();
                    $('#add_quantity_2').show();
                    $('#exampleModalLabel').text("Update User").css('font-weight','bold');
                    $('#productModal').modal('show');
                    
                    

                }
            });


  });



$(document).on('click', '#update', function(){

    if ($('#UserName').val().trim()=="") {
        $('#UserName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'User Name is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#password').val().trim()==""){
        $('#password').val("");
        $.alert({
            title:'Sorry !',
            content: 'Password is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

    else if($('#role').val().trim()==""){
        $('#role').val("");
        $.alert({
            title:'Sorry !',
            content: 'Role is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }
   
      else{
     $.ajax({
        url:"processing_pos/update_user.php",
        method: "post",
        data:$('form').serialize(),
        dataType: "text",
        success: function(data){
          if (data==1) {
          var x="Updated successfully!";
                      $.alert({
              title:'Success !',
              content: x,
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                      
                  

                  $('#save').show();
                        $('#update').hide();
                        $('#add_quantity').hide();
                        location.reload();
                      }else{
                        console.log(data);
                             $.alert({
              title:'Message !',
              content: 'Connection Timeout Please try again',
              type:'red',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                      }
        }
      });
    }
  });



  $(document).on('click', '.deleteHandler', function(){
var product_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to delete?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing_pos/delete_user.php",
                method: "post",
                data:{product_id:product_id},  
                dataType:"text",
                success:function(data){
                  if (data==1) {
                               $.alert({
              title:'Success !',
              content:'Deleted Successfully',
              type:'green',
              boxWidth:'400px',
              theme:'light',
              useBootstrap:false,
              autoClose:'ok|4000'
            });
                    location.reload();
                  
                    // resetting();
                    $('#save').show();
                    $('#update').hide();
                    
                  }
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

//   function calculate_stock_value(){

//             $.ajax({
//                 url:"processing/stock_value.php",
//                 method: "post",
//                 data: $('form').serialize(),
//                 dataType: "html",
//                 success:function(data){
                   
//                console.log(data);
               
//              // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED
//                 const numberFormatter=new Intl.NumberFormat('en-us',{
//                     style:'currency',
//                     currency:'KES',
//                 });
//               document.getElementById("my_stock_value").innerHTML = "Stock Value = " + numberFormatter.format(data);
//                 // AUTO CALCULATING THE TOTALS CURRENCY FORMATTED END

//                 }
//             });


            
            
// }



 // Menu Toggle Script
    $("#menu-toggle").click(function(e) {
      e.preventDefault();
      $("#wrapper").toggleClass("toggled");
    });


    });
  </script>