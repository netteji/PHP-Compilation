<?php
// Filter - Courses
$subject = "Courses";
$values = [4, 7, 4, 9];
$limit = 5;
print_r(array_filter($values, fn($x) => $x > $limit));
echo PHP_EOL;
