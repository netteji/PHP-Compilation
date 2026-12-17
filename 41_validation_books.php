<?php
// Validation - Books
$subject = "Books";
$values = [1, 4, 1, 6];
$limit = 2;
if ($limit < 0) { throw new InvalidArgumentException("Invalid value"); } echo $limit;
echo PHP_EOL;
