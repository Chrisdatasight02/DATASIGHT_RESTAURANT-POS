<?php

$servername="localhost";
$username="multidos_hotel_datasight";
$password="U8Qpv7NuSqnVWZLbjMvu";
$dbname="multidos_hotel_datasight";

$conn=new mysqli($servername,$username,$password,$dbname);

if($conn->connect_error){
	die("Connection failed :" .$conn->connect_error); 
}

?>