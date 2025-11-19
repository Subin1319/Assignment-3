<?php
$inventory = [
    ["id" => 101, "name" => "Laptop", "price" => 75000, "stock" => 10],
    ["id" => 102, "name" => "Mouse", "price" => 500, "stock" => 50],
    ["id" => 103, "name" => "Keyboard", "price" => 1200, "stock" => 0],
    ["id" => 104, "name" => "Monitor", "price" => 25000, "stock" => 5]
];

echo "<h3>PRODUCT INVENTORY</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr><th>ID</th><th>Name</th><th>Price (Rs.)</th><th>Stock</th></tr>";

$totalValue = 0;
foreach ($inventory as $product) {
    echo "<tr>";
    echo "<td>" . $product["id"] . "</td>";
    echo "<td>" . $product["name"] . "</td>";
    echo "<td>" . $product["price"] . "</td>";
    echo "<td>" . $product["stock"] . "</td>";
    echo "</tr>";

    $totalValue += $product["price"] * $product["stock"];
}
echo "</table><br>";

echo "<strong>OUT OF STOCK:</strong><br>";
foreach ($inventory as $product) {
    if ($product["stock"] == 0) {
        echo "- " . $product["name"] . " (ID: " . $product["id"] . ")<br>";
    }
}

echo "<br><strong>LOW STOCK (Need Reorder):</strong><br>";
foreach ($inventory as $product) {
    if ($product["stock"] < 10 && $product["stock"] > 0) {
        echo "- " . $product["name"] . " (ID: " . $product["id"] . ") - Only " . $product["stock"] . " units left<br>";
    }
}

echo "<br><strong>Total Inventory Value: Rs. " . number_format($totalValue) . "</strong>";
?>
