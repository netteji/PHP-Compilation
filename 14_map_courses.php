<?php
// Map - Courses
$subject = "Courses";
$values = [4, 7, 4, 9];
$limit = 5;
print_r(array_map(fn($x) => $x * $limit, $values));
echo PHP_EOL;
