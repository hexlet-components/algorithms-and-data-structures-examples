<?php

declare(strict_types=1);

class DoublyLinkedListNode
{
    public function __construct(
        public int $value,
        public ?DoublyLinkedListNode $previous,
        public ?DoublyLinkedListNode $next,
    ) {}
}

class DoublyLinkedList
{
    public ?DoublyLinkedListNode $head = null;

    public ?DoublyLinkedListNode $tail = null;

    public function insertBegin(int $value): void
    {
        if ($this->head === null) {
            $node = new DoublyLinkedListNode($value, null, null);
            $this->head = $node;
            $this->tail = $node;
        } else {
            $node = new DoublyLinkedListNode($value, null, $this->head);
            $this->head->previous = $node;
            $this->head = $node;
        }
    }

    public function insertEnd(int $value): void
    {
        if ($this->tail === null) {
            $node = new DoublyLinkedListNode($value, null, null);
            $this->tail = $node;
            $this->head = $node;
        } else {
            $node = new DoublyLinkedListNode($value, $this->tail, null);
            $this->tail->next = $node;
            $this->tail = $node;
        }
    }

    public function removeBegin(): ?int
    {
        if ($this->head === null) {
            return null;
        }

        $result = $this->head->value;

        if ($this->head == $this->tail) {
            $this->head = null;
            $this->tail = null;
        } else {
            $this->head = $this->head->next;
            assert($this->head !== null);
            $this->head->previous = null;
        }

        return $result;
    }

    /**
     * @return Generator<int>
     */
    public function fore(): Generator
    {
        $current = $this->head;

        while ($current !== null) {
            yield $current->value;
            $current = $current->next;
        }
    }
}

/**
 * @param iterable<int> $items
 */
function sum(iterable $items): int
{
    $result = 0;

    foreach ($items as $item) {
        $result = $result + $item;
    }

    return $result;
}

$list = new DoublyLinkedList();
$list->insertBegin(1);
$list->insertBegin(2);
$list->insertBegin(3);
$list->insertBegin(4);

print_r(sum($list->fore())); // => 10
echo "\n";

$list->insertEnd(5);
assert($list->tail !== null);
echo "tail {$list->tail->value}\n";
echo 'sum ', sum($list->fore()), "\n";
echo "removeBegin {$list->removeBegin()}\n";
echo "removeBegin {$list->removeBegin()}\n";
echo 'sum ', sum($list->fore()), "\n";
echo "removeBegin {$list->removeBegin()}\n";
echo "removeBegin {$list->removeBegin()}\n";
echo "removeBegin {$list->removeBegin()}\n";
echo 'empty ', $list->head === null && $list->tail === null ? 'yes' : 'no', "\n";
