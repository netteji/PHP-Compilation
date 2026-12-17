<?php
// Json - Students
$subject = "Students";
$values = [3, 6, 3, 8];
$limit = 4;
echo json_encode(["items"=>$values], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
echo PHP_EOL;
