<?php

declare(strict_types=1);

class LinkedListNode
{
    public function __construct(
        public mixed $value,
        public ?LinkedListNode $next,
    ) {}
}

class LinkedList
{
    public ?LinkedListNode $head = null;

    public function add(mixed $value): void
    {
        $this->head = new LinkedListNode($value, $this->head);
    }

    public function insert(int $index, mixed $value): void
    {
        if ($this->head === null) {
            $this->head = new LinkedListNode($value, null);
        } else if ($index === 0) {
            $this->add($value);
        } else {
            $current = $this->head;
            while ($current->next !== null && $index > 1) {
                $current = $current->next;
                $index = $index - 1;
            }

            $current->next = new LinkedListNode($value, $current->next);
        }
    }

    public function contains(mixed $value): bool
    {
        $current = $this->head;
        while ($current !== null) {
            if ($current->value === $value) {
                return true;
            }

            $current = $current->next;
        }

        return false;
    }

    public function length(): int
    {
        $result = 0;
        $current = $this->head;

        while ($current !== null) {
            $result = $result + 1;
            $current = $current->next;
        }

        return $result;
    }

    public function remove(): mixed
    {
        if ($this->head === null) {
            return null;
        }

        $value = $this->head->value;
        $this->head = $this->head->next;

        return $value;
    }

    public function removeAt(int $index): mixed
    {
        if ($this->head === null) {
            return null;
        } else if ($index === 0 || $this->head->next === null) {
            return $this->remove();
        } else {
            $current = $this->head;
            assert($current->next !== null);
            while ($current->next->next !== null && $index > 1) {
                $current = $current->next;
                assert($current->next !== null);
                $index = $index - 1;
            }

            $value = $current->next->value;
            $current->next = $current->next->next;

            return $value;
        }
    }
}

$list = new LinkedList();
$list->add(3);
$list->add(12);
$list->add(8);
$list->add(5);
echo "length {$list->length()}\n";
echo 'contains 12 ', $list->contains(12) ? 'true' : 'false', "\n";
echo 'contains 7 ', $list->contains(7) ? 'true' : 'false', "\n";
$list->insert(2, 10);
$list->insert(0, 1);
$list->insert(9, 7);
echo "length {$list->length()}\n";
echo "removeAt 2 {$list->removeAt(2)}\n";
echo "removeAt 9 {$list->removeAt(9)}\n";
echo "remove {$list->remove()}\n";
echo "remove {$list->remove()}\n";
echo "length {$list->length()}\n";
