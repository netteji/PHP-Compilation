<?php
// Json - Products
$subject = "Products";
$values = [2, 5, 2, 7];
$limit = 3;
echo json_encode(["items"=>$values], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
echo PHP_EOL;
