<?php
// Validation - Students
$subject = "Students";
$values = [3, 6, 3, 8];
$limit = 4;
if ($limit < 0) { throw new InvalidArgumentException("Invalid value"); } echo $limit;
echo PHP_EOL;
