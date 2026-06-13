# DATASIGHT_RESTAURANT-POS
Restaurant and bar project
Datasight project INSTALL XAMMP SERVER ON LOCAL COMPUETER/LAPTOP CHECK XAMMP FOLDER IN C DRIVE AFTER INSTALLATION UPLOAD POS PROJECT SOURCE CODE FILES TO HTDOCS SUBFOLDER INSIDE XAMMP FOLDER CONNECT THE BACKEND WIT DATABASE OPEN db_connect subfolder inside the project and create database credetional #<?php

$servername="localhost";
$username="multidos_hotel_datasight";
$password="U8Qpv7NuSqnVWZLbjMvu";
$dbname="multidos_hotel_datasight";

$conn=new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
	die("Connection failed :" .$conn->connect_error); 
}

?>
#<?php

try {
    $connect = new PDO("mysql:host=localhost;dbname=multidos_hotel_datasight", "multidos_hotel_datasight", "U8Qpv7NuSqnVWZLbjMvu");
}catch (PDOException $e){
    echo "Connection failed: " . $e->getMessage();
}


?>
CLICK THREE DOTS TOP RIGHT CORNER ON BROWSER AND SELECT CREATE SHORTCUT TO ADD SYSTEM ICON ON THE DESKTOP
