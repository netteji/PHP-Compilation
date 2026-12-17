<?php
// Filter - Students
$subject = "Students";
$values = [3, 6, 3, 8];
$limit = 4;
print_r(array_filter($values, fn($x) => $x > $limit));
echo PHP_EOL;
