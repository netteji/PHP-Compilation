<?php
// Class - Students
$subject = "Students";
$values = [3, 6, 3, 8];
$limit = 4;
class Collection { public function __construct(private array $items) {} public function total(): int { return array_sum($this->items); } } echo (new Collection($values))->total();
echo PHP_EOL;
