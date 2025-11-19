<?php
function calculateAverage(...$marks) {
    if (count($marks) === 0) {
        return 0; 
    }
    $sum = array_sum($marks);
    $average = $sum / count($marks);
    return round($average, 2);
}

echo "Average (50, 60, 70): " . calculateAverage(50, 60, 70) . "<br>";
echo "Average (90, 85, 80, 95): " . calculateAverage(90, 85, 80, 95) . "<br>";
echo "Average (100): " . calculateAverage(100) . "<br>";
?>
