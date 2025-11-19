<?php
$comment = "This is a damn good product but the service is hell";
$badWords = ["damn", "hell"];

$censored = $comment; 
$count = 0;

foreach ($badWords as $word) {
    $occurrences = substr_count(strtolower($comment), strtolower($word));
    $count += $occurrences;

    $replacement = str_repeat("*", strlen($word));
    $censored = preg_replace("/\b$word\b/i", $replacement, $censored);
}

echo "Original: $comment<br>";
echo "Censored: $censored<br>";
echo "Words censored: $count";
?>
