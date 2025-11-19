<!--
1. Create an indexed array containing your 5 favorite foods.
-->

<?php

$favFoods = array("Momo", "Pizza", "Burger", "Sushi", "Pasta");


echo "My Favorite Foods:<br>";

$number = 1;
foreach ($favFoods as $food) {
    echo $number . ". " . $food . "<br>";
    $number++;
}
?>
