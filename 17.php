<?php
$tags = ["PHP", "Web Development", "Programming", "MySQL", "Backend"];

echo "Tags as array: [\"" . implode('", "', $tags) . "\"]<br><br>";

$tagString = implode(", ", $tags);
echo "Tags as string: $tagString<br><br>";

$tagsArray = explode(", ", $tagString);

if (in_array("PHP", $tagsArray)) {
    echo "\"PHP\" tag exists<br>";
} else {
    echo "\"PHP\" tag not found<br>";
}

if (in_array("JavaScript", $tagsArray)) {
    echo "\"JavaScript\" tag exists<br>";
} else {
    echo "\"JavaScript\" tag not found<br>";
}

sort($tagsArray);

echo "<br>Sorted tags: " . implode(", ", $tagsArray) . "<br>";

echo "Total tags: " . count($tagsArray);
?>
