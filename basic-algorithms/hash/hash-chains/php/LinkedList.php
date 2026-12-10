<?php

declare(strict_types=1);

class LinkedListNode
{
    public mixed $value;
    public ?LinkedListNode $next;

    public function __construct(mixed $value, ?LinkedListNode $next)
    {
        $this->value = $value;
        $this->next = $next;
    }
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

    public function append(mixed $value): void
    {
        $this->insert($this->length(), $value);
    }
}
