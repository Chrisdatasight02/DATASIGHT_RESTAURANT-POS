<?php 


date_default_timezone_set('Africa/Nairobi');//TO SET THE TIME ZONE
    $custom_date=date("Y-m-d"); //DATE
    $custom_time=date("h:i A"); //TIME
    $txtStartDate=$custom_date;
    $txtStopDate=$custom_date;
// $custom_date=date("Y-m-d"); //DATE
//     $custom_time=date("h:i A"); //TIME
//     $txtStartDate="2022-01-25";
//     $txtStopDate="2022-01-25";

$custom_date2=date("Y-m-d",strtotime("-1 years")); //DATE

$parts=explode('-', $custom_date);
echo $parts[0];

