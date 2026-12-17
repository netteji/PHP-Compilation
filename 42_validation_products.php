<?php
// Validation - Products
$subject = "Products";
$values = [2, 5, 2, 7];
$limit = 3;
if ($limit < 0) { throw new InvalidArgumentException("Invalid value"); } echo $limit;
echo PHP_EOL;
