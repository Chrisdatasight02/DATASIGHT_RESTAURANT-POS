<?php
include("db_conn/db.php");

$result = $conn->query("
    SELECT 
        s.id,
        s.guest_name,
        s.room_number,
        s.package,
        s.balance,
        s.status,
        s.checkin_date
    FROM stays s
    WHERE s.status='ACTIVE'
    ORDER BY s.id DESC
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);
?>