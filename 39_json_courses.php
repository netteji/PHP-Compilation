<?php
// Json - Courses
$subject = "Courses";
$values = [4, 7, 4, 9];
$limit = 5;
echo json_encode(["items"=>$values], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
echo PHP_EOL;
