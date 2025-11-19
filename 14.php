<?php
date_default_timezone_set('Asia/Kathmandu');

$birthdate = "2000-05-15";

$birthDateObj = new DateTime($birthdate);
$currentDate = new DateTime();

$age = $birthDateObj->diff($currentDate)->y;

echo "Birthdate: " . $birthDateObj->format("F d, Y") . "<br>";
echo "Current Date: " . $currentDate->format("F d, Y") . "<br>";
echo "Age: $age years old";
?>
