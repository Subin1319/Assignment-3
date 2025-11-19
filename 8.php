<?php
$email = "subinkarki@gmail.com";

echo "Original: " . $email . "<br>";

$cleanedEmail = strtolower(trim($email));
echo "Cleaned: " . $cleanedEmail . "<br>";

if (strpos($cleanedEmail, "@") !== false) {
    echo "Valid email format<br>";

    list($username, $domain) = explode("@", $cleanedEmail);

    echo "Username: " . $username . "<br>";
    echo "Domain: " . $domain . "<br>";
} else {
    echo "Invalid email format! '@' symbol missing.";
}
?>
