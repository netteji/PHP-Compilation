<?php
// Class - Products
$subject = "Products";
$values = [2, 5, 2, 7];
$limit = 3;
class Collection { public function __construct(private array $items) {} public function total(): int { return array_sum($this->items); } } echo (new Collection($values))->total();
echo PHP_EOL;
