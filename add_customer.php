<?php
session_start();
include("db_conn/db.php");


$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];

if ( (!isset($_SESSION['userName'])) ) {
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
<button type="button" class="btn btn-success" data-toggle="modal" id="show_product_insert_form">
 Add New customer
</button>

<!--EDIT/ADD PRODUCT MODAL-->

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="exampleModalLabel" >Modal title</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
             
        
            <form id="frmProduct">
                
                        
                            
                                <label style="color: green;font-weight: bolder">Customer</label>
                                <input type="text" class="form-control" id="expenseName" name="expenseName" placeholder="Customer Name" required="true">
                                
                           
                        
                        
                            
                                <label style="display: none;">Customer Id</label>
                                <input type="number" class="form-control" id="expense_id" name="expense_id" placeholder="Expense Id" required="true"style="display: none;" readonly>
                                
                            
                        

                    
                                <label style="color: green;font-weight: bolder">Contact</label>
                                <input type="number" class="form-control" id="contact" name="contact" placeholder="CONTACT" required="true">


                                <label style="color: green;font-weight: bolder">Company</label>
                                <input type="text" class="form-control" id="company" name="company" placeholder="COMPANY" required="true">


                                <label style="color: green;font-weight: bolder">Email</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="EMAIL" required="true">

                                 <label style="color: green;font-weight: bolder">VAT</label>
                                <input type="text" class="form-control" id="vat" name="vat" placeholder="VAT" required="true">

                                 <label style="color: green;font-weight: bolder">PIN</label>
                                <input type="text" class="form-control" id="pin" name="pin" placeholder="PIN" required="true">

                                 <label style="color: green;font-weight: bolder">ADDRESS</label>
                                <input type="text" class="form-control" id="address" name="address" placeholder="ADDRESS" required="true">

                                <label style="color: green;font-weight: bolder">CITY</label>
                                <input type="text" class="form-control" id="city" name="city" placeholder="CITY" required="true">

                                 <label style="color: green;font-weight: bolder">STATE</label>
                                <input type="text" class="form-control" id="state" name="state" placeholder="STATE" required="true">

                                 <label style="color: green;font-weight: bolder">COUNTRY</label>
                                <input type="text" class="form-control" id="country" name="country" placeholder="COUNTRY" required="true">


                                    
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
 
<br><br><br>

  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                          <thead>  
                               <tr class="btn-success">  
                                    <th >Customer Name</th> 
                                    <th >Contact</th>
                                    <th >Company</th>
                                     <th >Email</th>
                                     <th >VAT Number</th>
                                     <th >PIN Number</th>
                                      <th >ADDRESS</th>
                                      <th >CITY</th>
                                       <th >STATE</th>
                                       <th >COUNTRY</th>
                                      <th >Date Added</th> 
                                    <th >Added By</th>  
                                     <th >Edit</th>  
                                      <th >Delete</th>  
                                    
                               </tr>

                               </thead>
                               <tbody>   
                                
                                 <?php
                                 
   
                 $query = "SELECT * FROM customers ORDER BY id DESC";  
                 $result = mysqli_query($conn, $query); 
                              
                               while($row = mysqli_fetch_array($result))  
                               {  
                               ?>  
                               <tr>  
                                    <td><?php echo $row["name"]; ?></td>
                                    <td><?php echo $row["contact"]; ?></td>
                                    <td><?php echo $row["company"]; ?></td>
                                    <td><?php echo $row["email"]; ?></td>
                                    <td><?php echo $row["vat"]; ?></td>
                                    <td><?php echo $row["pin"]; ?></td>
                                    <td><?php echo $row["address"]; ?></td>
                                     <td><?php echo $row["city"]; ?></td>
                                      <td><?php echo $row["state"]; ?></td>
                                       <td><?php echo $row["country"]; ?></td>
                                    <td><?php echo $row["my_date"]; ?></td>
                                    <td><?php echo $row["posted_by"]; ?></td>
                                    

                                    <td><input type="button" name="edit" value="Edit" id="<?php echo $row["id"]; ?>" class="btn btn-success btn-sm EditHandler" /></td>  

                                    <td><input type="button" name="delete" value="Delete" id="<?php echo $row["id"]; ?>" class="btn btn-danger btn-sm deleteHandler" /></td>  

                                    
                                    
                                    
                               </tr>  
                               <?php 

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
 $("#mytable").DataTable();
    // $("#mytable").DataTable({
    //     dom: 'Bfrtip',
    //     buttons: [
    //           {
    //           extend:   'excelHtml5',
    //           text:     'Excel&nbsp;<i class="fa fa-file-excel"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-dark'
    //         },
    //          {
    //           extend:   'pdfHtml5',
    //           text:     'PDF&nbsp;<i class="fa fa-file-pdf"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-success'
    //         },
    //          {
    //           extend:   'print',
    //           text:     'Print&nbsp;<i class="fa fa-print"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-secondary'
    //         },
    //         {
    //           extend:   'copyHtml5',
    //           text:     'Copy&nbsp;<i class="fa fa-copy"></l>',
    //           titleAttr: 'Export to excell',
    //           className:  'btn btn-info'
    //         },
    //     ],
    // });
    // Datatables initialization End

    // calculate_stock_value();
    
    
    $('#show_product_insert_form').click(function(){
        $('#frmProduct').trigger("reset");
         $('#save').show();
         $('#update').hide();
         $('#add_quantity').hide();
         $('#add_quantity_2').hide(); 
         $('#exampleModalLabel').text("Add New Customer ").css('font-weight','bold');
        $('#productModal').modal('show');
        
    });

    $('#save').click(function(){

      if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
                $.alert({
                    title:'Sorry !',
                    content: 'Customer Name is required',
                    type:'red',
                    autoClose:'ok|3000'
                });

      }
      else if($('#contact').val().trim()==""){
        $('#amount').val("");
                $.alert({
                    title:'Sorry !',
                    content: 'Contact is required',
                    type:'red',
                    autoClose:'ok|3000'
                });
      }

     
      else{
            $.ajax({
                url:"processing_pos/add_customer.php",
                method: "post",
                data: $('form').serialize(),
                dataType: "html",
                success:function(data){
                   
                   
                    location.reload();
                    var x="Customer Added!";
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




$(document).on('click', '.EditHandler', function(){
    var expense_id = $(this).attr("id");

     $.ajax({
                url:"processing_pos/edit_customer.php",
                method: "post",
                data:{expense_id:expense_id},  
                dataType:"json",
                success:function(data){
                  console.log("data");
                    
                  $('#expenseName').val(data.name).css('font-weight','bold');  
                    $('#contact').val(data.contact).css('font-weight','bold');
                    $('#expense_id').val(data.id).css('font-weight','bold');

                   
                    $('#save').hide();
                    $('#update').show();
                    // $('#add_quantity_2').show();
                    $('#exampleModalLabel').text("Update Customer").css('font-weight','bold');
                    $('#productModal').modal('show');
                    
                    

                }
            });


  });





$(document).on('click', '#update', function(){

    if ($('#expenseName').val().trim()=="") {
        $('#expenseName').val(""); //resetting the product name field
        $.alert({
            title:'Sorry !',
            content: 'Customer Name is required',
            type:'red',
            autoClose:'ok|3000'
        });

    }
    else if($('#contact').val().trim()==""){
        $('#contact').val("");
        $.alert({
            title:'Sorry !',
            content: 'Contact is required',
            type:'red',
            autoClose:'ok|3000'
        });
    }

 
      else{
     $.ajax({
        url:"processing_pos/update_customer.php",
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
                url:"processing_pos/delete_customer.php",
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
                url:"processing_pos/stock_value.php",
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