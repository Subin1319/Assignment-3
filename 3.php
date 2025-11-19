<!--
3. Create an associative array for your student profile with the following keys:
name, roll_number, faculty, semester, email
Display the information in a formatted way.`
-->

<?php

$student = array(
    "name" => "SUbin Karki",
    "roll_number" => 42,
    "faculty" => "BCSIT",
    "semester" => 3,
    "email" => "subinkarki@gmail.com"
);


echo "<h3>STUDENT PROFILE</h3>";
echo "Name: " . $student["name"] . "<br>";
echo "Roll Number: " . $student["roll_number"] . "<br>";
echo "Faculty: " . $student["faculty"] . "<br>";
echo "Semester: " . $student["semester"] . "<br>";
echo "Email: " . $student["email"] . "<br>";
?>
