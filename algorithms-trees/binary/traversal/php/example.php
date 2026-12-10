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

    public function traverseRecursive(): void
    {
        $this->traverseRecursiveInner($this);
    }

    private function traverseRecursiveInner(?BinaryTreeNode $node): void
    {
        if ($node !== null) {
            echo "node = {$node->value}\n";
            $this->traverseRecursiveInner($node->left);
            $this->traverseRecursiveInner($node->right);
        }
    }

    public function traverseWithStack(): void
    {
        $stack = new SplStack();
        $stack->push($this);
        while (!$stack->isEmpty()) {
            $currentNode = $stack->pop();
            assert($currentNode instanceof BinaryTreeNode);

            echo "node = {$currentNode->value}\n";

            if ($currentNode->right !== null) {
                $stack->push($currentNode->right);
            }
            if ($currentNode->left !== null) {
                $stack->push($currentNode->left);
            }
        }
    }

    public function traverseWithQueue(): void
    {
        $queue = new SplQueue();
        $queue->enqueue($this);
        while (!$queue->isEmpty()) {
            $currentNode = $queue->dequeue();
            assert($currentNode instanceof BinaryTreeNode);
            echo "node = {$currentNode->value}\n";
            if ($currentNode->left !== null) {
                $queue->enqueue($currentNode->left);
            }
            if ($currentNode->right !== null) {
                $queue->enqueue($currentNode->right);
            }
        }
    }
}

$root = new BinaryTreeNode(8);
$root->left = new BinaryTreeNode(3, $root);
$root->right = new BinaryTreeNode(10, $root);
assert($root->left !== null);
$root->left->left = new BinaryTreeNode(1, $root->left);
$root->left->right = new BinaryTreeNode(6, $root->left);

echo "recursive\n";
$root->traverseRecursive();
echo "stack\n";
$root->traverseWithStack();
echo "queue\n";
$root->traverseWithQueue();
