<?php
$prices = [
    "Amazon" => 5000,
    "Flipkart" => 4500,
    "eBay" => 4800,
    "Snapdeal" => 5200
];

echo "<h3>PRICE COMPARISON</h3>";

foreach ($prices as $seller => $price) {
    echo "$seller: Rs. " . number_format($price, 0) . "<br>";
}

echo "<br><strong>Statistics:</strong><br>";

$highestPrice = max($prices);
$lowestPrice = min($prices);

$highestSeller = array_search($highestPrice, $prices);
$lowestSeller = array_search($lowestPrice, $prices);

$averagePrice = array_sum($prices) / count($prices);

$savings = $highestPrice - $lowestPrice;

echo "Highest Price: Rs. " . number_format($highestPrice, 0) . " ($highestSeller)<br>";
echo "Lowest Price: Rs. " . number_format($lowestPrice, 0) . " ($lowestSeller)<br>";
echo "Average Price: Rs. " . number_format($averagePrice, 0) . "<br>";
echo "Savings: Rs. " . number_format($savings, 0) . " (if you buy from $lowestSeller)<br>";

echo "<br><strong>Sorted by Price (Low to High):</strong><br>";

asort($prices);
foreach ($prices as $seller => $price) {
    echo "$seller: Rs. " . number_format($price, 0) . "<br>";
}
?>
