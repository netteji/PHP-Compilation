<?php
// Validation - Courses
$subject = "Courses";
$values = [4, 7, 4, 9];
$limit = 5;
if ($limit < 0) { throw new InvalidArgumentException("Invalid value"); } echo $limit;
echo PHP_EOL;
