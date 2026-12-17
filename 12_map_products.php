<?php
// Map - Products
$subject = "Products";
$values = [2, 5, 2, 7];
$limit = 3;
print_r(array_map(fn($x) => $x * $limit, $values));
echo PHP_EOL;
