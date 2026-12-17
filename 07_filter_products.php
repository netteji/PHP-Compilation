<?php
// Filter - Products
$subject = "Products";
$values = [2, 5, 2, 7];
$limit = 3;
print_r(array_filter($values, fn($x) => $x > $limit));
echo PHP_EOL;
