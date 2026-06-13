<?php 
include("db_conn/db.php");
date_default_timezone_set('Africa/Nairobi');  



header('Content-Type: application/json');
$id_type   = $_POST['id_type'] ?? '';
$id_number = $_POST['id_number'] ?? '';
$company = $_POST['company'] ?? '';
$guest   = $_POST['guest_name'] ?? '';
$phone   = $_POST['phone'] ?? '';
$email   = $_POST['email'] ?? '';
$country = $_POST['country'] ?? '';
$state   = $_POST['state'] ?? '';
$room    = $_POST['room'] ?? '';
$package = $_POST['package'] ?? '';


$national_id = null;
$passport_no = null;

if($id_type === "national_id"){
    $national_id = $id_number;
} elseif($id_type === "passport"){
    $passport_no = $id_number;
}

if(!$guest || !$room){
    echo json_encode([
        "success" => false,
        "message" => "Missing guest or room"
    ]);
    exit;
}

// check room availability
$check = $conn->query("SELECT status FROM rooms WHERE room_number='$room'");
$r = $check->fetch_assoc();

if(!$r || strtoupper($r['status']) != 'AVAILABLE'){
    echo json_encode([
        "success" => false,
        "message" => "Room not available"
    ]);
    exit;
}

$checkinTime = date("Y-m-d H:i:s");


// insert stay
$conn->query("
    INSERT INTO stays (
        guest_name,
        phone,
        email,
        country,
        state,
        company,
        room_number,
        package,
        checkin_date,
        id_type,
        id_number,
        national_id,
        passport_no
    ) VALUES (
        '$guest',
        '$phone',
        '$email',
        '$country',
        '$state',
        '$company',
        '$room',
        '$package',
        '$checkinTime',
        '$id_type',
        '$id_number',
        " . ($id_type === 'national_id' ? "'$id_number'" : "NULL") . ",
        " . ($id_type === 'passport' ? "'$id_number'" : "NULL") . "
    )
");

$invoice_id = $conn->insert_id;





// mark room occupied
$conn->query("
    UPDATE rooms 
    SET status='OCCUPIED' 
    WHERE room_number='$room'
");

echo json_encode([
    "success" => true,
    "invoice_id" => $invoice_id,
    "invoice_no" => "INV-" . $invoice_id,
    "checkin_time" => $checkinTime
]);
?>