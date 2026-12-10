<?php

declare(strict_types=1);

class AvlTreeNode
{
    public ?AvlTreeNode $left = null; // ссылка на левый дочерний узел

    public ?AvlTreeNode $right = null; // ссылка на правый дочерний

    public int $balanceFactor = 0; // показатель сбалансированности

    public int $height = 1; // высота поддерева с единственным узлом

    public ?AvlTreeNode $parent; // ссылка на родителя

    public int $value; // полезная нагрузка

    public function __construct(int $value, ?AvlTreeNode $parent)
    {
        $this->parent = $parent;
        $this->value = $value;
    }
}

function height(?AvlTreeNode $node): int
{
    return $node === null ? 0 : $node->height;
}

function updateNode(AvlTreeNode $node): void
{
    $node->height = 1 + max(height($node->left), height($node->right));
    $node->balanceFactor = height($node->left) - height($node->right);
}

function rotateRight(AvlTreeNode $node): AvlTreeNode
{
    $pivot = $node->left;
    assert($pivot !== null);
    $parent = $node->parent;
    $node->left = $pivot->right;
    if ($node->left !== null) {
        $node->left->parent = $node;
    }
    $pivot->right = $node;
    $pivot->parent = $parent;
    $node->parent = $pivot;

    if ($parent !== null) {
        if ($parent->left === $node) {
            $parent->left = $pivot;
        } else {
            $parent->right = $pivot;
        }
    }

    updateNode($node);
    updateNode($pivot);
    return $pivot;
}

$root = new AvlTreeNode(40, null);
$root->left = new AvlTreeNode(20, $root);
$root->right = new AvlTreeNode(50, $root);
assert($root->left !== null);
$root->left->left = new AvlTreeNode(10, $root->left);
$root->left->right = new AvlTreeNode(30, $root->left);
assert($root->left->left !== null);
$root->left->left->left = new AvlTreeNode(5, $root->left->left);

updateNode($root->left->left);
updateNode($root->left);
updateNode($root);
echo $root->value . ' ' . $root->balanceFactor . "\n";

$root = rotateRight($root);
echo $root->value . ' ' . $root->balanceFactor . "\n";
assert($root->right !== null);
assert($root->right->left !== null);
assert($root->right->left->parent !== null);
echo $root->right->left->value . ' ' . $root->right->left->parent->value . "\n";
