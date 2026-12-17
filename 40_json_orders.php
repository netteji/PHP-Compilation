<?php
// Json - Orders
$subject = "Orders";
$values = [5, 8, 5, 10];
$limit = 6;
echo json_encode(["items"=>$values], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
echo PHP_EOL;
