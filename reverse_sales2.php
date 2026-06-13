<?php
session_start();
include("db_conn/db.php");



$MY_CKECKS=$_SESSION['userRole'];
$MY_ROLE="ADMIN";

$DOCTOR_NAME=$_SESSION['userName'];


// if ( (!isset($_SESSION['userNameId'])) && (!isset($_SESSION['userName'])) && (!isset($_SESSION['userRole'])) || $MY_CKECKS != $MY_ROLE) {
//   header("Location: login/index.php");
// }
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

    
     <h5 style="text-align: right;" class="container">Welcome: <?php echo $_SESSION['userName']; ?></h5>
 <div class="container">  





<div class="container-fluid">
 



<div style="background-color: #d1d1e0;border-radius: 15px;">
<form method="post">
<div class="row">
    <div class="col-sm-3">
        <label><b>Start Date</b></label>
        <input type="date" name="startDate" id="startDate" class="form-control" style="width: 200px">&nbsp;&nbsp;&nbsp;
    </div>
    <div class="col-sm-3">
        <label><b>Stop Date</b></label>
        <input type="date" name="stopDate" id="stopDate" class="form-control" style="width: 200px">
    </div>
   
    <div class="col-sm-3">
        <label><b>Search</b></label><br>
        <input type="submit" class="btn btn-info" name="search" id="search" value="search">
    </div>


    
</div>
</form>

</div>

 <div style="text-align: left;padding-left: 15px">
      <!-- <p class="fa fa-user"  style="font-size: 25px; color: white;padding-top: 5px;padding-bottom: 5px;padding-left: 7px;padding-right: 7px;border-radius: 5px;background-color: #007bff"> &nbsp;Sales&emsp;Total: <b id="total_sales"></b>&emsp;&emsp; </p> -->
      <span class="fas fa-circle-notch fa-spin"></span>
      </div>


  <div class="col-sm-12">
       <table class="table table-bordered" id="mytable">
                      <!--     <thead>  
                               <tr style="background-color: #007bff;color: #FFFFFF">
                                   <th >Name</th> 
                                    <th >BP</th>
                                    <th >SP</th> 
                                    <th >Qty</th>  
                                    <th >Total</th>
                                     <th style="display: none;">Action</th>
                                     
                                    

                               </tr>

                               </thead> -->
                               <tbody id="my_data">   
                                
                           
                             
                               </tbody> 
                          </table>
      <!-- <div class="panel-body table" id="user_data">
         
      </div> -->
    </div>




    <div class="modal" tabindex="-1" role="dialog" id="transactions">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background-color:#007bff;color: white;font-weight: bolder;;">
        <h5 class="modal-title">Products</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        
          <table class="table table-hover">
                          <thead>  
                               <tr style="font-size: 12p;color: blue;">  
                                   
                                     <th >PRODUCT</th>
                                     <th>PRICE</th>
                                   
                                    <th >QTY</th> 
                                    <th >TOTAL</th>
                                   <!-- <th >Action</th> -->
                                 
                               </tr>
                            </thead>
                               <tbody id="all_transactions">   
                               </tbody> 
            </table>
            <div id="total"></div>
          
      </div>
      <div class="modal-footer">
        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

// $("#mytable").DataTable(
// {
//         dom: 'lBfrtip',
//         buttons: [
//                {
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
//         "lengthMenu" : [50,100,1000,2000],
        
//     }
//   );
    // Datatables initialization End





    $(document).on('click', '#search', function(e){
      e.preventDefault();
        var START_DATE = $("#startDate").val();
        var STOP_DATE = $("#stopDate").val();

        console.log(START_DATE);
        console.log(STOP_DATE);

        $.ajax({
            url:"processing_pos/load_sales_reverse.php",
            method:"POST",
            data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
            dataType:"html",
            success:function(data){
                
                $('#my_data').html("");
                $('#my_data').html(data);
                //$('#mytable').modal('show');
                
                 $.ajax({
            url:"processing_pos/load_sales_report_total.php",
            method:"POST",
            data:{
              START_DATE:START_DATE,
              STOP_DATE:STOP_DATE,
            },
            dataType:"text",
            success:function(data2){
                console.log("Second ajax");
               // alert(data2);
                $('#total_sales').html("");
                $('#total_sales').html(data2);
                //$('#mytable').modal('show');
            }
        });
            }
        });
    });











$(document).on('click', '.reversing_sales', function(){
    var transaction_id = $(this).attr("id");
   

     $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

                $.ajax({
                url:"processing_pos/reversing_sales.php",
                method: "post",
                data:{transaction_id:transaction_id},  
                dataType:"text",
                success:function(data){
                    console.log(data);
                    // if (data=="1") {
                                  $.alert({
                    title:'Success !',
                    content: 'Reversed Successfully',
                    type:'green',
                    autoClose:'ok|3000'
                });

                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                    // }
                  
                }
            });

        },
        no:function(){

        }
      }

    });
    
  });













    
  $(document).on('click', '.do_recon', function(){
var payment_id = $(this).attr("id");
$(this).prop('disabled', true);
var currow=$(this).closest('tr');
var the_status=currow.find('td:eq(2)').text("Recon done? YES");


  
   $.ajax({
                url:"processing/reconciliation.php",
                method: "post",
                data:{payment_id:payment_id},
                dataType:"text",
                success:function(data){
               
                  
                }
            }); 


    
  });








    $(document).on('click', '.remove_sales_2', function(){
var transaction_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/reverse_sales2.php",
                method: "post",
                data:{transaction_id:transaction_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });








    $(document).on('click', '.remove_sales_3', function(){
var transaction_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/reverse_sales3.php",
                method: "post",
                data:{transaction_id:transaction_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });










    $(document).on('click', '.remove_sales_4', function(){
var transaction_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/reverse_sales4.php",
                method: "post",
                data:{transaction_id:transaction_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });






 $(document).on('click', '.remove_sales_5', function(){
var transaction_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/reverse_sales5.php",
                method: "post",
                data:{transaction_id:transaction_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });







 $(document).on('click', '.remove_sales_6', function(){
var transaction_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to Reverse?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/reverse_sales6.php",
                method: "post",
                data:{transaction_id:transaction_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });


















$(document).on('click', '.more_details', function(){
 var id = $(this).attr("id");
//console.log(patient_id);
  $.ajax({
      url:"processing_pos/fetch_sales.php",
      method: "post",
      data: {id:id},
      dataType: "html",
      success:function(data){
       console.log(data);
     $('#all_transactions').html(""); 
    $('#all_transactions').html(data);
        // Disable click outside of bootstrap modal area to close modal
  $('#patient_modal_More_Details').modal({backdrop: 'static', keyboard: false})
  // open the modal
    $('#transactions').modal('show');
    
}
    });

  
      
  });







$(document).on('click', '.reprint', function(){
        var supplier_id = $(this).attr("id");
window.location = "reprint_receipts.php?Last_Insert_Id=" + supplier_id;

    });








  $(document).on('click', '.deleteHandler', function(){
var supplier_id = $(this).attr("id");
    $.confirm({
      title:'Please Confirm!',
      content:'Are you sure you want to delete?',
      theme:'supervan',
      buttons:
      {
        yes:function(){

          

      $.ajax({
                url:"processing/delete_sales.php",
                method: "post",
                data:{supplier_id:supplier_id},
                dataType:"text",
                success:function(data){
               location.reload();
                  
                   console.log(data);
                    $('#save').show();
                    $('#update').hide();
                    

                }
            });

        },
        no:function(){
                   // console.log(data);
        }
      }

    });
    
    
  });



    $(document).on('click', '.statement', function(){
        var client_id = $(this).attr("id");
        if(client_id != '')
        {
            $.ajax({
                url:"processing/statement_Copy.php",
                method:"POST",
                data:{client_id:client_id},
                success:function(data){
                    $('#insert_form')[0].reset();
                    $('#client_detail').html(data);
                    $('#dataModal').modal('show');

                }
            });
        }
    });


     $(document).on('click', '.remove_product', function(){
        var client_id = $(this).attr("id");
         var purchase_id=$(this).parent().parent().find("td:nth-child(1)").text();
         console.log(client_id);
        console.log(purchase_id);
        if(client_id != '')
        {
            $.ajax({
                url:"processing/delete_sales_two.php",
                method:"POST",
                data:{client_id:client_id,purchase_id:purchase_id,},
                success:function(data){
                  console.log(data);
                    location.reload();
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