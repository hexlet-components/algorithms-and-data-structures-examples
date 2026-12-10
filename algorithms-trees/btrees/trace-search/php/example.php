<?php

declare(strict_types=1);

class BTreeNode
{
    public bool $leaf = false; // Флаг показывает, что текущий узел является листовым

    public array $keys = []; // Массив ключей (полезной нагрузки) узла

    public ?BTreeNode $parent; // Ссылка на родителя

    public array $children = []; // Массив дочерних узлов

    public function __construct(int $value, ?BTreeNode $parent = null)
    {
        $this->keys = [$value];
        $this->parent = $parent;
    }
}

function traceSearch(?BTreeNode $node, int $value): bool
{
    while ($node !== null) {
        $index = 0;
        while ($index < count($node->keys) && $node->keys[$index] < $value) {
            $index += 1;
        }
        echo implode(',', $node->keys) . " $index\n";
        if ($index < count($node->keys) && $node->keys[$index] === $value) {
            return true;
        }
        if ($node->leaf) {
            return false;
        }
        $node = $node->children[$index];
    }
    return false;
}

$root = new BTreeNode(20);
$root->keys = [20, 40];
foreach ([[5, 10], [25, 30], [45, 50]] as $keys) {
    $child = new BTreeNode($keys[0], $root);
    $child->keys = $keys;
    $child->leaf = true;
    $root->children[] = $child;
}
$found30 = traceSearch($root, 30);
echo (int) $found30 . "\n";
$found35 = traceSearch($root, 35);
echo (int) $found35 . "\n";
