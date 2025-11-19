<?php
$username = "  Subin123  ";
$username = trim($username);
$length = strlen($username);
echo "Username: " . $username . "<br>";
echo "Length: " . $length . " characters<br>";
if ($length < 5) {
    echo "Username is too short! Must be at least 5 characters.";
} elseif ($length > 15) {
    echo "Username is too long! Must not exceed 15 characters.";
} else {
    echo "Username is valid (5-15 characters)";
}
?>
