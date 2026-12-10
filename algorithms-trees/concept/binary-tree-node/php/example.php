<?php

declare(strict_types=1);

class BinaryTreeNode
{
    public ?BinaryTreeNode $child1 = null;

    public ?BinaryTreeNode $child2 = null;

    public ?BinaryTreeNode $parent = null;

    public mixed $value;

    public function __construct(mixed $value, ?BinaryTreeNode $parent = null)
    {
        $this->parent = $parent;
        $this->value = $value;
    }
}

$root = new BinaryTreeNode('A');
$root->child1 = new BinaryTreeNode('B', $root);
$root->child2 = new BinaryTreeNode('C', $root);
assert($root->child1 !== null);
$root->child1->child1 = new BinaryTreeNode('D', $root->child1);
$root->child1->child2 = new BinaryTreeNode('E', $root->child1);

$path = [];
$node = $root->child1->child2;
while ($node !== null) {
    $path[] = $node->value;
    $node = $node->parent;
}
echo implode(' ', $path) . "\n";
