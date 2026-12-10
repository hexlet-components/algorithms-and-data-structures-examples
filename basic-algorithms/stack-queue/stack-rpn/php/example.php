<?php

declare(strict_types=1);

class Stack
{
    /** @var list<float> */
    public array $items = [];

    public function push(float $value): void
    {
        array_push($this->items, $value);
    }

    public function pop(): ?float
    {
        return array_pop($this->items);
    }

    public function isEmpty(): bool
    {
        return count($this->items) == 0;
    }
}

$stack = new Stack();
$expression = '3 2 + 4 5 + *';
$lexems = explode(' ', $expression);
foreach ($lexems as $lexem) {
    switch ($lexem) {
        case '+':
            $b = $stack->pop();
            $a = $stack->pop();
            $stack->push($a + $b);
            break;
        case '-':
            $b = $stack->pop();
            $a = $stack->pop();
            $stack->push($a - $b);
            break;
        case '*':
            $b = $stack->pop();
            $a = $stack->pop();
            $stack->push($a * $b);
            break;
        case '/':
            $b = $stack->pop();
            $a = $stack->pop();
            $stack->push($a / $b);
            break;
        default:
            $stack->push(floatval($lexem));
    }
}

echo $stack->pop(), "\n"; // 45
