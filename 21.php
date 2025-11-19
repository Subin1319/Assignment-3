<?php
function createProfile($name, $role = "student", $status = "active") {
    echo "Name: $name<br>";
    echo "Role: $role<br>";
    echo "Status: $status<br><br>";
}

createProfile("Ram"); // Only name
createProfile("Sita", "Teacher"); // Name and role
createProfile("Hari", "Admin", "Inactive"); // All three parameters
?>
