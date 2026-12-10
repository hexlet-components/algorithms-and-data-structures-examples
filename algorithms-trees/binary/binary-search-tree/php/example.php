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

    public function findNode(int $value): ?BinaryTreeNode
    {
        $node = $this;

        while ($node) {
            if ($value == $node->value) {
                return $node;
            }
            if ($value < $node->value) {
                $node = $node->left;
            } else {
                $node = $node->right;
            }
        }

        return null;
    }

    public function insertNode(int $value): void
    {
        $this->innerInsertNode($value, $this);
    }

    public function innerInsertNode(int $value, ?BinaryTreeNode $parentNode = null): void
    {
        $parentNode = $parentNode ?? $this;

        if ($value < $parentNode->value) {
            if ($parentNode->left === null) {
                $parentNode->left = new BinaryTreeNode($value, $parentNode);
            } else {
                $this->innerInsertNode($value, $parentNode->left);
            }
        }
        if ($value > $parentNode->value) {
            if ($parentNode->right === null) {
                $parentNode->right = new BinaryTreeNode($value, $parentNode);
            } else {
                $this->innerInsertNode($value, $parentNode->right);
            }
        }
    }

    public function removeNode(int $value): ?BinaryTreeNode
    {
        return $this->innerRemoveNode($value, $this);
    }

    private function innerRemoveNode(int $value, ?BinaryTreeNode $node): ?BinaryTreeNode
    {
        if ($node === null) {
            return null;
        }

        if ($value < $node->value) {
            $node->left = $this->innerRemoveNode($value, $node->left);

            return $node;
        }

        if ($value > $node->value) {
            $node->right = $this->innerRemoveNode($value, $node->right);

            return $node;
        }

        if ($node->left === null) {
            return $node->right;
        }
        if ($node->right === null) {
            return $node->left;
        }

        $original = $node;
        $node = $node->right;
        while ($node->left !== null) {
            $node = $node->left;
        }

        assert($original->right !== null);
        $node->right = $this->removeMin($original->right);
        $node->left = $original->left;

        return $node;
    }

    // из правого поддерева убирается тот самый минимальный узел, который встал
    // на место удалённого: иначе он остаётся ссылкой сам на себя
    private function removeMin(BinaryTreeNode $node): ?BinaryTreeNode
    {
        if ($node->left === null) {
            return $node->right;
        }

        $node->left = $this->removeMin($node->left);

        return $node;
    }
}

function printFind(BinaryTreeNode $root, int $value): void
{
    $node = $root->findNode($value);
    echo "find {$value} " . ($node === null ? 'null' : $node->value) . "\n";
}

$root = new BinaryTreeNode(8);
foreach ([3, 10, 1, 6, 14, 4, 7, 13] as $value) {
    $root->insertNode($value);
}

printFind($root, 6);
printFind($root, 5);
printFind($root, 13);

echo "remove 3\n";
$root->removeNode(3);
printFind($root, 3);
printFind($root, 4);
printFind($root, 1);
printFind($root, 6);

echo "remove 10\n";
$root->removeNode(10);
printFind($root, 10);
printFind($root, 14);
printFind($root, 13);
