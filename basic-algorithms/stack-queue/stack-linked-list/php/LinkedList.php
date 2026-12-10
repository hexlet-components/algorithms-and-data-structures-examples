<?php

class LinkedListNode
{
    public $value;
    public $next;

    public function __construct($value, $next)
    {
        $this->value = $value;
        $this->next = $next;
    }
}

class LinkedList
{
    public $head = null;

    public function add($value)
    {
        $this->head = new LinkedListNode($value, $this->head);
    }

    public function insert($index, $value)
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

    public function contains($value)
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

    public function length()
    {
        $result = 0;
        $current = $this->head;

        while ($current !== null) {
            $result = $result + 1;
            $current = $current->next;
        }

        return $result;
    }

    public function remove()
    {
        if ($this->head === null) {
            return null;
        }

        $value = $this->head->value;
        $this->head = $this->head->next;

        return $value;
    }

    public function removeAt($index)
    {
        if ($this->head === null) {
            return null;
        } else if ($index === 0 || $this->head->next === null) {
            return $this->remove();
        } else {
            $current = $this->head;
            while ($current->next->next !== null && $index > 1) {
                $current = $current->next;
                $index = $index - 1;
            }

            $value = $current->next->value;
            $current->next = $current->next->next;

            return $value;
        }
    }

    public function append($value)
    {
        $this->insert($this->length(), $value);
    }
}
