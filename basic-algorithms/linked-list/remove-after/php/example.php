<?php

declare(strict_types=1);

class DemoNode
{
    public function __construct(
        public int $value,
        public ?DemoNode $next = null,
    ) {}
}

function removeAfter(DemoNode $previous): ?DemoNode
{
    $removed = $previous->next;
    if ($removed === null) {
        return null;
    }
    $previous->next = $removed->next;
    $removed->next = null;
    return $removed;
}

$lines = [];
$head = new DemoNode(10, new DemoNode(20, new DemoNode(30)));
$removed = removeAfter($head);
assert($removed !== null);
$lines[] = (string) $removed->value;
assert($head->next !== null);
$lines[] = $head->value . ' ' . $head->next->value;
$lines[] = $removed->next === null ? 'detached' : 'linked';
$lines[] = removeAfter($head->next) === null ? 'none' : 'removed';
echo implode("\n", $lines) . "\n";
