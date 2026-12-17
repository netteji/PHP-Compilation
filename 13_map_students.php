<?php
// Map - Students
$subject = "Students";
$values = [3, 6, 3, 8];
$limit = 4;
print_r(array_map(fn($x) => $x * $limit, $values));
echo PHP_EOL;
