<?php
// Validation - Orders
$subject = "Orders";
$values = [5, 8, 5, 10];
$limit = 6;
if ($limit < 0) { throw new InvalidArgumentException("Invalid value"); } echo $limit;
echo PHP_EOL;
