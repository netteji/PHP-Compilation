<?php
// Class - Books
$subject = "Books";
$values = [1, 4, 1, 6];
$limit = 2;
class Collection { public function __construct(private array $items) {} public function total(): int { return array_sum($this->items); } } echo (new Collection($values))->total();
echo PHP_EOL;
