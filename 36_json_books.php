<?php
// Json - Books
$subject = "Books";
$values = [1, 4, 1, 6];
$limit = 2;
echo json_encode(["items"=>$values], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
echo PHP_EOL;
