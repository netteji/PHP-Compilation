<?php
// Map - Books
$subject = "Books";
$values = [1, 4, 1, 6];
$limit = 2;
print_r(array_map(fn($x) => $x * $limit, $values));
echo PHP_EOL;
