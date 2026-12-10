<?php

require_once __DIR__ . '/LinkedList.php';

class Stack
{
    public $items;

    public function __construct()
    {
        $this->items = new LinkedList();
    }

    public function push($value)
    {
        $this->items->add($value);
    }

    public function pop()
    {
        return $this->items->remove();
    }

    public function isEmpty()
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
