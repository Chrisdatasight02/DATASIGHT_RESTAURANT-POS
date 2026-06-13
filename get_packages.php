<?php
include("db_conn/db.php");

$result = $conn->query("SELECT * FROM room_packages ORDER BY id DESC");

echo '<option value="">Select Package</option>';

while($row = $result->fetch_assoc()){
    echo '<option value="'.$row['package_name'].'">'
        .$row['package_name'].' ('.$row['price'].')'
        .'</option>';
}
?>