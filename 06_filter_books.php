<?php
// Filter - Books
$subject = "Books";
$values = [1, 4, 1, 6];
$limit = 2;
print_r(array_filter($values, fn($x) => $x > $limit));
echo PHP_EOL;
