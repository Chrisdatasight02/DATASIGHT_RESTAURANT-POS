<?php
session_start();
include("../db_conn/db.php");
    $uname=$_POST["username_variable"];
    $Pass=$_POST["password_variable"];
    $Member_group=$_POST["member"];

//To prevent from mysqli injections
$uname=stripcslashes($uname);
$Pass=stripcslashes($Pass);
$uname=mysqli_real_escape_string($conn,$uname);
$Pass=mysqli_real_escape_string($conn,$Pass);
//To prevent from mysqli injections End

$EncryptedPassword=md5($Pass);

    $query = "SELECT * FROM login WHERE username = '".$uname."' AND password='".$EncryptedPassword."' AND role='".$Member_group."'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_array($result);

    if($row > 0){
        $theId=$row[0];
        $theUname=$row[1];
        $theRole=$row[3];
        echo "$theRole"; //To get the role of the user
        $_SESSION['userNameId']=$theId;
        $_SESSION['userName']=$theUname;
        $_SESSION['userRole']=$theRole;
        
        // include("../sms/index.php"); 

    }
    
    else{
        echo "no";

    }
//    echo json_encode($row);





?>