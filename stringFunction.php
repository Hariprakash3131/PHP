<?php 
$name = "  my name is Prakash  ";

// Length
echo "Length: " . strlen($name) . "<br>";

// Lowercase
echo "Lowercase: " . strtolower($name) . "<br>";

// Uppercase
echo "Uppercase: " . strtoupper($name) . "<br>";

// First character uppercase
echo "Ucfirst: " . ucfirst(trim($name)) . "<br>";

// First character of each word uppercase
echo "Ucwords: " . ucwords(trim($name)) . "<br>";

// Remove spaces (both sides)
echo "Trim: '" . trim($name) . "'<br>";

// Remove spaces (left)
echo "Ltrim: '" . ltrim($name) . "'<br>";

// Remove spaces (right)
echo "Rtrim: '" . rtrim($name) . "'<br>";

// Reverse string
echo "Reverse: " . strrev($name) . "<br>";

// Find position of word
echo "Position of 'Prakash': " . strpos($name, "Prakash") . "<br>";

// Replace word
echo "Replace: " . str_replace("Prakash", "Hari", $name) . "<br>";

// Substring
echo "Substring: " . substr($name, 0, 10) . "<br>";

// Compare strings
echo "Compare: " . strcmp("PHP", "PHP") . "<br>";

// String to array
$str = "PHP,HTML,CSS";
echo "Explode: ";
print_r(explode(",", $str));
echo "<br>";

// Array to string
$arr = ["PHP", "HTML", "CSS"];
echo "Implode: " . implode("-", $arr) . "<br>";

// Repeat string
echo "Repeat: " . str_repeat("PHP ", 3) . "<br>";

// Count words
echo "Word Count: " . str_word_count($name) . "<br>";

// Shuffle string
echo "Shuffle: " . str_shuffle("PHP") . "<br>";
?>


<!-- strlen
strtolower
strtoupper
trim
strpos
str_replace
substr
explode
implode
strcmp -->
