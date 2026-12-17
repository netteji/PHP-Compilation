<?php
// Filter - Orders
$subject = "Orders";
$values = [5, 8, 5, 10];
$limit = 6;
print_r(array_filter($values, fn($x) => $x > $limit));
echo PHP_EOL;
