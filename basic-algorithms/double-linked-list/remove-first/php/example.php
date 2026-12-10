<?php

declare(strict_types=1);

class DemoNode
{
    public ?DemoNode $next = null;

    public function __construct(
        public int $value,
        public ?DemoNode $previous = null,
    ) {}
}

class DemoList
{
    public ?DemoNode $head = null;
    public ?DemoNode $tail = null;

    public function removeFirst(): int
    {
        if ($this->head === null) {
            return -1;
        }
        $removed = $this->head;
        $this->head = $removed->next;
        if ($this->head === null) {
            $this->tail = null;
        } else {
            $this->head->previous = null;
        }
        $removed->next = null;
        return $removed->value;
    }
}

$lines = [];
$list = new DemoList();
$list->head = new DemoNode(10);
$list->tail = new DemoNode(20, $list->head);
$list->head->next = $list->tail;
$lines[] = (string) $list->removeFirst();
assert($list->head !== null && $list->tail !== null);
$lines[] = $list->head->value . ' ' . $list->tail->value;
if ($list->head->previous !== null) {
    throw new RuntimeException('previous');
}
$lines[] = (string) $list->removeFirst();
$lines[] = (string) $list->removeFirst();
$lines[] = $list->head === null && $list->tail === null ? 'empty' : 'broken';
echo implode("\n", $lines) . "\n";
