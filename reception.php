<?php
session_start();
if (!isset($_SESSION['userName'])) {
    header("Location: ../login/index.php");
    exit;
}

include("db_conn/db.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reception Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- IMPORTANT: jQuery (you were using $ but not loading it) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: fixed;
            background: #0b3d0b;
            color: white;
            padding: 20px;
        }

        .sidebar h4 {
            margin-bottom: 20px;
        }

        .sidebar p {
            padding: 10px;
            cursor: pointer;
            border-radius: 5px;
        }

        .sidebar p:hover {
            background: rgba(255,255,255,0.1);
        }

        .main {
            margin-left: 260px;
            padding: 20px;
        }

        .card-box {
            border-radius: 10px;
        }
    </style>
</head>

<body>

      <a href="expenses.php"><img src="logo/home.png" style="width: 70px;padding-left: 20px"></a>
<!-- LINK TO GO BACK TO HOME PAGEVIA HOT LINK -->


<!-- SIDEBAR -->
<div class="sidebar">
    <h4>🏨 RECEPTION</h4>

    <p onclick="showSection('dashboard')">🏠 Dashboard</p>
    <p onclick="showSection('setup')">⚙️ Setup</p>
    <p onclick="showSection('checkin')">🛎 Check-In</p>
    <p onclick="showSection('stays')">🛏 Active Stays</p>
    <p onclick="showSection('billing')">🧾 Billing</p>
    <p onclick="showSection('pool')">🏊 Swimming Pool</p>
    <p onclick="showSection('conference')">🎤 Conference</p>
</div>

<!-- MAIN CONTENT -->
<div class="main">

<!-- ================= DASHBOARD ================= -->
<div id="dashboardSection">

    <h3>Reception Dashboard</h3>
    <p>Welcome, <?php echo $_SESSION['userName']; ?></p>

    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-success card-box">
                <div class="card-body">
                    <h5>Occupied Rooms</h5>
                    <h3>0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info card-box">
                <div class="card-body">
                    <h5>Available Rooms</h5>
                    <h3>0</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning card-box">
                <div class="card-body">
                  <h3 id="pendingBills">Ksh 0</h3>
                   
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger card-box">
                <div class="card-body">
                    <h5>Maintenance</h5>
                    <h3>0</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="card mt-4">
        <div class="card-header">Active Guests</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Guest</th>
                        <th>Unit</th>
                        <th>Check-In</th>
                        <th>Balance</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">No active stays</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ================= SETUP ================= -->
<div id="setupSection" style="display:none;">
    <h3>⚙️ Setup</h3>

    <div class="row">
<div class="col-md-4">
    <div class="card p-3">
        <h5>Add Room</h5>

        <input type="text" id="roomNumber" class="form-control mb-2" placeholder="Room Number">
        <input type="text" id="roomType" class="form-control mb-2" placeholder="Room Type">
        <input type="number" id="roomPrice" class="form-control mb-2" placeholder="Price">
        <input type="text" id="roomDesc" class="form-control mb-2" placeholder="Description">

        <button class="btn btn-success w-100" onclick="saveRoom()">Save Room</button>
    </div>
</div>
        
<div class="col-md-4">
    <div class="card p-3">
        <h5>Room Packages</h5>

        <input type="text" id="packageName" class="form-control mb-2" placeholder="Package Name">
        <input type="number" id="packagePrice" class="form-control mb-2" placeholder="Price">

        <button class="btn btn-primary w-100" onclick="savePackage()">Save Package</button>
    </div>
</div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Conference</h5>
                <input type="text" class="form-control mb-2" placeholder="Hall Name">
                <input type="number" class="form-control mb-2" placeholder="Price">
                <button class="btn btn-warning w-100">Save</button>
            </div>
        </div>

    </div>

    <br>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Swimming Pool</h5>
                <input type="text" class="form-control mb-2" placeholder="Adult/Kids">
                <input type="number" class="form-control mb-2" placeholder="Price">
                <button class="btn btn-info w-100">Save</button>
            </div>
        </div>
    </div>
</div>
<!-- ================= CHECKIN ================= -->
<div id="checkinSection" style="display:none;">
    <h3>🛎 Check-In</h3>

    <div class="card p-4">

        <h4 class="mb-3">Guest Check-In</h4>

        <div class="row">

            <div class="col-md-6 mb-2">
                <input type="text" id="guestName" class="form-control" placeholder="Guest Name">
            </div>

            <div class="col-md-6 mb-2">
                <input type="text" id="phone" class="form-control" placeholder="Phone Number">
            </div>


            <div class="col-md-6 mb-2">
                <input type="email" id="email" class="form-control" placeholder="Email Address">
            </div>

            <div class="col-md-6 mb-2">
    <input type="text" id="company" class="form-control" placeholder="Company Name (Optional)">
</div>


            <div class="col-md-6 mb-2">
                <input type="text" id="country" class="form-control" placeholder="Country of Origin">
            </div>

            <div class="col-md-6 mb-2">
                <input type="text" id="state" class="form-control" placeholder="State / City">
            </div>

            <!-- ID TYPE -->
            <!-- ID TYPE -->
<div class="col-md-6 mb-2">
    <select name="id_type" id="idType" class="form-control" onchange="toggleIdField()">
        <option value="">Select ID Type</option>
        <option value="national_id">National ID</option>
        <option value="passport">Passport No.</option>
    </select>
</div>
<input type="text" id="nationalIdNumber" class="form-control" placeholder="Enter National ID Number" style="display:none;">

<input type="text" id="passportNumber" class="form-control" placeholder="Enter Passport Number" style="display:none;">
            <div class="col-md-6 mb-2">
                <select id="roomSelect" class="form-control"></select>
            </div>

         <div class="col-md-6 mb-2">
    <select id="package" class="form-control">
        <option value="">Loading packages...</option>
    </select>
</div>

        </div>

        <button class="btn btn-success w-100 mt-3" onclick="checkIn()">
            CHECK IN GUEST
        </button>

    </div>
</div>
<!-- ================= OTHER MODULES ================= -->
<div id="staysSection" style="display:none;">
    <h3>🛏 Active Stays</h3>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Guest</th>
               <th>Room</th>
               <th>Check-In</th>
                <th>Balance</th>
                <th>Status</th>
                 <th>Action</th>
            </tr>
        </thead>

        <tbody id="activeStaysTable">
            <tr>
                <td colspan="5" class="text-center">Loading...</td>
            </tr>
        </tbody>
    </table>
</div>
<div id="billingSection" style="display:none;"><h3>🧾 Billing</h3></div>
<div id="poolSection" style="display:none;"><h3>🏊 Swimming Pool</h3></div>
<div id="conferenceSection" style="display:none;"><h3>🎤 Conference</h3></div>

</div>

<script>
// SINGLE CLEAN SECTION SWITCHER
function showSection(section) {

    let sections = [
        'dashboardSection',
        'setupSection',
        'checkinSection',
        'staysSection',
        'billingSection',
        'poolSection',
        'conferenceSection'
    ];

    sections.forEach(id => {
        document.getElementById(id).style.display = 'none';
    });

    document.getElementById(section + 'Section').style.display = 'block';

    if(section === 'checkin') {
        loadAvailableRooms();
        loadPackages(); // 🔥 IMPORTANT
    }
}




// LOAD ROOMS
function loadAvailableRooms() {

    $.ajax({
        url: 'get_rooms.php',
        type: 'GET',
        dataType: 'json',
        success: function(rooms) {

            let html = '<option value="">Select Room</option>';

            rooms.forEach(function(r){
                html += `<option value="${r.number}">
                            ${r.number} (${r.type})
                         </option>`;
            });

            $('#roomSelect').html(html);
        },
        error: function(xhr){
            console.log("ROOM LOAD ERROR:", xhr.responseText);
            $('#roomSelect').html('<option value="">Failed to load rooms</option>');
        }
    });
}

// CHECK IN
function checkIn(){

    let guestName = $.trim($('#guestName').val());
    let phone     = $.trim($('#phone').val());
    let email     = $.trim($('#email').val());
    let country   = $.trim($('#country').val());
    let state     = $.trim($('#state').val());
    let company = $.trim($('#company').val());

    // ROOM FIX (this is the REAL issue area)
    let room = $('#roomSelect').val();

    if(room === null || room === undefined || room === ""){
        room = $('#roomSelect option:selected').val();
    }

    let packageType = $('#package').val();

    console.log("CHECK-IN DATA:", {
        guestName,
        phone,
        email,
        country,
        state,
        room,
        packageType
    });

    // STRICT VALIDATION (no confusion)
    if(guestName === ""){
        alert("Guest Name is required");
        return;
    }

    if(phone === ""){
        alert("Phone Number is required");
        return;
    }

    if(!room || room === ""){
        alert("Please select a room before continuing");
        return;
    }

    // SEND DATA
    $.ajax({
    url: 'process_checkin.php',
    type: 'POST',
    data: {
        guest_name: guestName,
        phone: phone,
        email: email,
        country: country,
        state: state,
        room: room,
        package: packageType,
        company: company,
        id_type: $('#idType').val(),
        id_number: $('#idType').val() === "national_id"
            ? $('#nationalIdNumber').val()
            : $('#passportNumber').val()
    },
        success: function(res){

            if(res.success){

                alert("Check-in successful\nInvoice: " + res.invoice_no);

                window.open("invoice.php?id=" + res.invoice_id, "_blank");

                // reset form
                $('#guestName').val('');
                $('#phone').val('');
                $('#email').val('');
                $('#country').val('');
                $('#state').val('');
                $('#roomSelect').val('');

                loadAvailableRooms();

            } else {
                alert(res.message || "Check-in failed");
            }
        },
        error: function(xhr){
            console.log("SERVER ERROR:", xhr.responseText);
            alert("Server error occurred during check-in");
        }
    });
}
// DEFAULT VIEW
document.getElementById('dashboardSection').style.display = 'block';

function toggleIdField() {
    let type = document.getElementById("idType").value;

    let national = document.getElementById("nationalIdNumber");
    let passport = document.getElementById("passportNumber");

    // always reset first
    national.style.display = "none";
    passport.style.display = "none";

    if (type === "national_id") {
        national.style.display = "block";
    } 
    else if (type === "passport") {
        passport.style.display = "block";
    }
}


document.getElementById("nationalIdNumber").style.display = "none";
document.getElementById("passportNumber").style.display = "none";
function saveRoom(){

    let roomNumber = $.trim($('#roomNumber').val());
    let roomType   = $.trim($('#roomType').val());
    let price      = $.trim($('#roomPrice').val());
    let desc       = $.trim($('#roomDesc').val());

    if(roomNumber === "" || roomType === ""){
        alert("Room number and type required");
        return;
    }

    $.ajax({
        url: 'save_room.php',
        type: 'POST',
        dataType: 'json',
        data: {
            room_number: roomNumber,
            room_type: roomType,
            price: price,
            description: desc
        },
        success: function(res){

            if(res.success){
                alert("Room saved successfully");

                $('#roomNumber').val('');
                $('#roomType').val('');
                $('#roomPrice').val('');
                $('#roomDesc').val('');

                loadAvailableRooms();
            } else {
                alert(res.message || "Failed to save room");
            }
        },
        error: function(xhr){
            console.log(xhr.responseText);
            alert("Server error saving room");
        }
    });
}

function savePackage(){

    let name  = $.trim($('#packageName').val());
    let price = $.trim($('#packagePrice').val());

    if(name === ""){
        alert("Package name required");
        return;
    }

    $.ajax({
        url: 'save_package.php',
        type: 'POST',
        dataType: 'json',
        data: {
            name: name,
            price: price
        },
        success: function(res){

            console.log("PACKAGE RESPONSE:", res);

            if(res.success === true){

                alert("Package saved");

                $('#packageName').val('');
                $('#packagePrice').val('');

                loadPackages();

            } else {
                alert(res.message || "Package not saved");
            }
        },
        error: function(xhr){
            console.log("PACKAGE ERROR:", xhr.responseText);
            alert("Server error saving package");
        }
    });
}

function loadPackages(){

    $.ajax({
        url: 'get_packages.php',
        type: 'GET',
        success: function(data){
            $('#package').html(data);
        }
    });

}

function loadActiveGuests(){

    $.ajax({
        url: 'get_active_stays.php',
        type: 'GET',
        dataType: 'json',
        success: function(res){

            console.log("ACTIVE STAYS:", res);

            let html = "";

            if(!res || res.length === 0){
                html = `<tr><td colspan="6" class="text-center">No active stays</td></tr>`;
            } else {

                res.forEach(r => {
                    html += `
                    <tr>
                        <td>${r.guest_name}</td>
                        <td>${r.room_number}</td>
                        <td>${r.checkin_date}</td>
                        <td>${r.balance}</td>
                        <td>${r.status}</td>
                        <td>
                            <button class="btn btn-danger btn-sm"
                                onclick="checkoutRoom(${r.room_id})">
                                Check Out
                            </button>
                        </td>
                    </tr>`;
                });
            }

            $("#activeStaysTable").html(html);
        },
        error: function(xhr){
            console.log("ACTIVE STAYS ERROR:", xhr.responseText);
            $("#activeStaysTable").html(
                `<tr><td colspan="6" class="text-center text-danger">
                    Failed to load data
                </td></tr>`
            );
        }
    });
}
loadActiveGuests();





function loadDashboardStats(){

    $.ajax({
        url: 'dashboard_stats.php',
        type: 'GET',
        dataType: 'json',
        success: function(res){

            $(".bg-success h3").text(res.occupied);
            $(".bg-info h3").text(res.available);
            $(".bg-warning h3").text("Ksh " + res.pending);
        }
    });
}


loadDashboardStats();


function loadPendingBills(){

    $.ajax({
        url: 'dashboard_stats.php',
        type: 'GET',
        dataType: 'json',
        success: function(res){

            $("#pendingBills").text("Ksh " + res.pending);
        }
    });
}


loadPendingBills();



function checkoutRoom(room_id){

    if(!confirm("Confirm checkout?")) return;

    $.ajax({
        url: 'checkout.php',
        type: 'POST',
        dataType: 'json',
        data: {
            room_id: room_id
        },
        success: function(res){

            if(res.success){
                alert(
                    "Checkout successful\n" +
                    "Nights: " + res.nights + "\n" +
                    "Total: Ksh " + res.total + "\n" +
                    "Balance: Ksh " + res.balance
                );

                loadActiveGuests();
                loadDashboardStats();

            } else {
                alert(res.message);
            }
        },
        error: function(xhr){
            console.log(xhr.responseText);
            alert("Checkout failed");
        }
    });
}


</script>

</body>
</html>