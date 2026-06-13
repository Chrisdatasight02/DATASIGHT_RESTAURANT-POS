<?php
include("db_conn/db.php");
date_default_timezone_set('Africa/Nairobi');  

$id = $_GET['id'] ?? null;

if(!$id){
    die("Invoice not found");
}

// ✅ GET STAY + JOIN ROOM + PACKAGE
$result = $conn->query("
    SELECT 
        s.*,
        r.room_type,
        p.package_name,
        p.price AS package_price
    FROM stays s
    LEFT JOIN rooms r ON s.room_number = r.room_number
    LEFT JOIN room_packages p ON s.package = p.package_name
    WHERE s.id='$id'
");

$data = $result->fetch_assoc();

if(!$data){
    die("Invalid invoice");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Check-In Invoice</title>

    <style>
        body{
            font-family: Arial;
            padding: 30px;
            background: #f4f6f9;
        }

        .invoice-box{
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }

        .receipt{
            text-align:center;
            line-height:1.5;
            margin-bottom: 15px;
        }

        .row{
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .label{
            font-weight: bold;
        }

        .btn{
            margin-top: 20px;
            padding: 10px 20px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
            width: 100%;
            border-radius: 5px;
        }

        @media print {
            .btn { display: none; }
            body { background: white; }
            .invoice-box { box-shadow: none; }
        }
    </style>
</head>

<body>

<div class="invoice-box">

    <!-- HEADER -->
    <div class="receipt">

        <strong>SUMMER GREEN GARDEN</strong><br>
        CONTACT: +254799734425<br>
        KISUMU : BUSIA RD<br>
        PIN: P051856955B<br>
        PAYBILL: 542542<br>
        ACC/NO: 32257

        <hr>

        <strong>CHECK-IN INVOICE</strong><br>
        <small>Generated: <?= date("Y-m-d H:i:s") ?></small>

    </div>

    <hr>

    <!-- GUEST INFO -->
    <div class="row">
        <div class="label">Guest Name:</div>
        <div><?= $data['guest_name'] ?></div>
    </div>

    <?php if(!empty($data['company'])): ?>
<div class="row">
    <div class="label">Ministry/Company:</div>
    <div><?= $data['company'] ?></div>
</div>
<?php endif; ?>


<?php if(!empty($data['id_number'])): ?>
    <div class="row">
        <div class="label">
            <?= $data['id_type'] === 'passport' ? 'Passport' : 'National ID' ?>:
        </div>
        <div><?= $data['id_number'] ?></div>
    </div>
<?php endif; ?>
    <div class="row">
        <div class="label">Phone:</div>
        <div><?= $data['phone'] ?></div>
    </div>

    <div class="row">
        <div class="label">Email:</div>
        <div><?= $data['email'] ?></div>
    </div>

    <div class="row">
        <div class="label">Country:</div>
        <div><?= $data['country'] ?></div>
    </div>

    <hr>


    <!-- STAY DETAILS -->
    <div class="row">
    <div>
        <strong>Room:</strong> <?= $data['room_number'] ?> (<?= $data['room_type'] ?>)
    </div>
</div>

    <div class="row">
        <div class="label">Package:</div>
        <div>
            <?= $data['package_name'] ?> (<?= number_format($data['package_price'],2) ?>)
        </div>
    </div>

    <div class="row">
        <div class="label">Check-In Time:</div>
        <div><?= $data['checkin_date'] ?></div>
    </div>



    <hr>

<div style="margin-top: 40px; display: flex; justify-content: space-between;">
    
    <div>
        <strong>Guest Signature:</strong>
        <div style="margin-top: 40px; border-top: 1px solid #000; width: 250px;"></div>
    </div>

    <div>
        <strong>Reception Signature:</strong>
        <div style="margin-top: 40px; border-top: 1px solid #000; width: 250px;"></div>
    </div>

</div>

<br>

    <button class="btn" onclick="window.print()">PRINT INVOICE</button>

</div>



</body>
</html>