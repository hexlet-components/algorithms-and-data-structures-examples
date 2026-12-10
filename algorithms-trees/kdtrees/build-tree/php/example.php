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
}

$points = [
    ['x' => 1, 'y' => 2],
    ['x' => 3, 'y' => 4],
    ['x' => 5, 'y' => 6],
    ['x' => 7, 'y' => 8],
];

$dimensions = ['x', 'y'];

$tree = KDTreeNode::buildTree($points, 0, $dimensions, null);
assert($tree !== null, 'дерево построено');
assert($tree->left !== null, 'у корня есть левый потомок');
assert($tree->right !== null, 'у корня есть правый потомок');
assert($tree->left->left !== null, 'у левого потомка есть свой левый');
echo $tree->obj['x'] . ' ' . $tree->obj['y'] . "\n";
echo $tree->left->obj['x'] . ' ' . $tree->left->obj['y'] . "\n";
echo $tree->right->obj['x'] . ' ' . $tree->right->obj['y'] . "\n";
echo $tree->left->left->obj['x'] . ' ' . $tree->left->left->obj['y'] . "\n";
