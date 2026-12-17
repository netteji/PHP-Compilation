<?php
// Class - Orders
$subject = "Orders";
$values = [5, 8, 5, 10];
$limit = 6;
class Collection { public function __construct(private array $items) {} public function total(): int { return array_sum($this->items); } } echo (new Collection($values))->total();
echo PHP_EOL;
