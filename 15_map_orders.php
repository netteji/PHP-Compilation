<?php
// Map - Orders
$subject = "Orders";
$values = [5, 8, 5, 10];
$limit = 6;
print_r(array_map(fn($x) => $x * $limit, $values));
echo PHP_EOL;
