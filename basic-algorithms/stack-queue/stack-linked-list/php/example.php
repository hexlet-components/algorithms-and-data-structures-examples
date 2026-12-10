<?php

declare(strict_types=1);

require_once __DIR__ . '/LinkedList.php';

class Stack
{
    public LinkedList $items;

    public function __construct()
    {
        $this->items = new LinkedList();
    }

    public function push(int $value): void
    {
        $this->items->add($value);
    }

    public function pop(): ?int
    {
        /** @var int|null $value */
        $value = $this->items->remove();

        return $value;
    }

    public function isEmpty(): bool
    {
        return $this->items->head === null;
    }
}

$stack = new Stack();
$stack->push(1);
$stack->push(2);
$stack->push(3);
echo $stack->pop(), "\n"; // 3
echo $stack->pop(), "\n"; // 2
echo $stack->isEmpty() ? 'empty' : 'not empty', "\n"; // not empty
echo $stack->pop(), "\n"; // 1
echo $stack->isEmpty() ? 'empty' : 'not empty', "\n"; // empty
