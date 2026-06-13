<?php
include("../db_conn/db.php");


$PAYMENT_ID=$_POST['payment_id'];
$RECON_DONE="YES";

$query_three="UPDATE n_payments SET reconciliation_done='".$RECON_DONE."' WHERE id='".$PAYMENT_ID."'";
		mysqli_query($conn,$query_three);




     mysqli_close($conn);


?>