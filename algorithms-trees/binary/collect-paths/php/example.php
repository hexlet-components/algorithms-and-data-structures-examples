<?php

declare(strict_types=1);

class BinaryTreeNode
{
    public ?BinaryTreeNode $left = null; // ссылка на левый дочерний узел

    public ?BinaryTreeNode $right = null; // ссылка на правый дочерний узел

    public ?BinaryTreeNode $parent = null; // ссылка на родителя

    public int $value; // полезная нагрузка

    public function __construct(int $value, ?BinaryTreeNode $parent = null)
    {
        $this->parent = $parent;
        $this->value = $value;
    }
}

function collectPaths(?BinaryTreeNode $node, array $path = []): array
{
    if ($node === null) {
        return [];
    }
    $nextPath = [...$path, $node->value];
    if ($node->left === null && $node->right === null) {
        return [$nextPath];
    }
    return [...collectPaths($node->left, $nextPath), ...collectPaths($node->right, $nextPath)];
}

$root = new BinaryTreeNode(8);
$root->left = new BinaryTreeNode(3, $root);
$root->right = new BinaryTreeNode(10, $root);
assert($root->left !== null);
$root->left->left = new BinaryTreeNode(1, $root->left);
$root->left->right = new BinaryTreeNode(6, $root->left);

$paths = collectPaths($root);
foreach ($paths as $path) {
    echo implode(' ', $path) . "\n";
}
