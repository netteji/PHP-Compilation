<?php
// Class - Courses
$subject = "Courses";
$values = [4, 7, 4, 9];
$limit = 5;
class Collection { public function __construct(private array $items) {} public function total(): int { return array_sum($this->items); } } echo (new Collection($values))->total();
echo PHP_EOL;
