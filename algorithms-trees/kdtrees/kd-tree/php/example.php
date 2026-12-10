<?php

declare(strict_types=1);

class KDTreeNode
{
    public array $obj;

    public int $dimension;

    public ?self $right = null;

    public ?self $left = null;

    public ?self $parent = null;

    public function __construct(array $obj, int $dimension, ?KDTreeNode $parent)
    {
        $this->parent = $parent;
        $this->obj = $obj;
        $this->dimension = $dimension;
    }

    public static function buildTree(array $points, int $depth, array $dimensions, ?KDTreeNode $parent): ?KDTreeNode
    {
        // Здесь выбираем, на какой оси проводим разбиение пространства
        $dim = $depth % count($dimensions);

        if (count($points) == 0) {
            return null;
        }
        if (count($points) == 1) {
            return new KDTreeNode($points[0], $dim, $parent);
        }

        usort($points, function (array $a, array $b) use ($dimensions, $dim): int {
            return $a[$dimensions[$dim]] - $b[$dimensions[$dim]];
        });

        // Выбираем медиану и добавляем ее в дерево
        $median = intdiv(count($points), 2);
        $node = new KDTreeNode($points[$median], $dim, $parent);

        // Правое и левое подпростанство продолжаем делить рекурсивно
        $node->left = self::buildTree(array_slice($points, 0, $median), $depth + 1, $dimensions, $node);
        $node->right = self::buildTree(
            array_slice($points, $median + 1, count($points)),
            $depth + 1,
            $dimensions,
            $node,
        );

        return $node;
    }

    const DIMENSIONS = ['x', 'y'];

    public function insertNode(array $value): void
    {
        if ($this->hasPoint($value, $this)) {
            return;
        }
        $this->insertNodeRecursive($value, $this);
    }

    private function insertNodeRecursive(array $value, KDTreeNode $parentNode): void
    {
        $axis = self::DIMENSIONS[$parentNode->dimension];
        $nextDimension = ($parentNode->dimension + 1) % count(self::DIMENSIONS);

        if ($value[$axis] < $parentNode->obj[$axis]) {
            if ($parentNode->left === null) {
                $parentNode->left = new KDTreeNode($value, $nextDimension, $parentNode);
            } else {
                $this->insertNodeRecursive($value, $parentNode->left);
            }

            return;
        }

        if ($parentNode->right === null) {
            $parentNode->right = new KDTreeNode($value, $nextDimension, $parentNode);
        } else {
            $this->insertNodeRecursive($value, $parentNode->right);
        }
    }

    private function hasPoint(array $value, ?KDTreeNode $node): bool
    {
        if ($node === null) {
            return false;
        }
        if ($value['x'] === $node->obj['x'] && $value['y'] === $node->obj['y']) {
            return true;
        }
        $axis = self::DIMENSIONS[$node->dimension];
        if ($value[$axis] < $node->obj[$axis]) {
            return $this->hasPoint($value, $node->left);
        }
        if ($value[$axis] > $node->obj[$axis]) {
            return $this->hasPoint($value, $node->right);
        }
        return $this->hasPoint($value, $node->left) || $this->hasPoint($value, $node->right);
    }

    public function removeNode(array $value): ?KDTreeNode
    {
        return $this->removePoint($value, $this);
    }

    private function findMin(?KDTreeNode $node, int $dimension): ?KDTreeNode
    {
        if ($node === null) {
            return null;
        }
        if ($node->dimension === $dimension) {
            return $node->left === null ? $node : $this->findMin($node->left, $dimension);
        }
        $axis = self::DIMENSIONS[$dimension];
        $best = $node;
        foreach ([$node->left, $node->right] as $child) {
            $candidate = $this->findMin($child, $dimension);
            if ($candidate !== null && $candidate->obj[$axis] < $best->obj[$axis]) {
                $best = $candidate;
            }
        }
        return $best;
    }

    private function removePoint(array $value, ?KDTreeNode $node): ?KDTreeNode
    {
        if ($node === null) {
            return null;
        }
        $axis = self::DIMENSIONS[$node->dimension];
        if ($value['x'] === $node->obj['x'] && $value['y'] === $node->obj['y']) {
            if ($node->right !== null) {
                $replacement = $this->findMin($node->right, $node->dimension);
                assert($replacement !== null, 'в правом поддереве есть узел');
                $node->obj = $replacement->obj;
                $node->right = $this->removePoint($replacement->obj, $node->right);
            } elseif ($node->left !== null) {
                $replacement = $this->findMin($node->left, $node->dimension);
                assert($replacement !== null, 'в левом поддереве есть узел');
                $node->obj = $replacement->obj;
                $node->right = $this->removePoint($replacement->obj, $node->left);
                $node->left = null;
            } else {
                return null;
            }
        } else {
            if ($value[$axis] <= $node->obj[$axis]) {
                $node->left = $this->removePoint($value, $node->left);
            }
            if ($value[$axis] >= $node->obj[$axis]) {
                $node->right = $this->removePoint($value, $node->right);
            }
        }
        if ($node->left !== null) {
            $node->left->parent = $node;
        }
        if ($node->right !== null) {
            $node->right->parent = $node;
        }
        return $node;
    }

    public function nearestSearch(array $point, ?KDTreeNode $node, array &$bestNodes, int $maxNodes): void
    {
        if ($node === null || $maxNodes <= 0) {
            return;
        }
        $distance = hypot($point['x'] - $node->obj['x'], $point['y'] - $node->obj['y']);
        $bestNodes[] = [$node->obj, $distance];
        usort($bestNodes, fn(array $a, array $b): int => $a[1] <=> $b[1]);
        if (count($bestNodes) > $maxNodes) {
            array_pop($bestNodes);
        }
        $axis = self::DIMENSIONS[$node->dimension];
        $delta = $point[$axis] - $node->obj[$axis];
        $bestChild = $delta < 0 ? $node->left : $node->right;
        $otherChild = $delta < 0 ? $node->right : $node->left;
        $this->nearestSearch($point, $bestChild, $bestNodes, $maxNodes);
        if (count($bestNodes) < $maxNodes || abs($delta) <= $bestNodes[count($bestNodes) - 1][1]) {
            $this->nearestSearch($point, $otherChild, $bestNodes, $maxNodes);
        }
    }
}

$points = [
    ['x' => 5, 'y' => 5],
    ['x' => 3, 'y' => 4],
    ['x' => 7, 'y' => 2],
    ['x' => 6, 'y' => 8],
    ['x' => 8, 'y' => 6],
];
$tree = KDTreeNode::buildTree($points, 0, ['x', 'y'], null);
assert($tree !== null, 'дерево построено');
$tree = $tree->removeNode(['x' => 6, 'y' => 99]);
assert($tree !== null, 'дерево не опустело');
echo $tree->obj['x'] . ' ' . $tree->obj['y'] . ' ' . $tree->dimension . "\n";
$tree = $tree->removeNode(['x' => 6, 'y' => 8]);
assert($tree !== null, 'дерево не опустело');
echo $tree->obj['x'] . ' ' . $tree->obj['y'] . ' ' . $tree->dimension . "\n";
$tree->insertNode(['x' => 6, 'y' => 1]);
$best = [];
$tree->nearestSearch(['x' => 6, 'y' => 0], $tree, $best, 1);
echo $best[0][0]['x'] . ' ' . $best[0][0]['y'] . "\n";
