<?php
include("db_conn/db.php");

header('Content-Type: application/json');

$sql = "SELECT 
            id AS room_id,
            guest_name,
            room_number,
            checkin_date,
            balance,
            status
        FROM stays
        WHERE status = 'Active'";

$result = mysqli_query($conn, $sql);

$data = [];

while($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
exit;