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

    public function findNode(int $value): ?BTreeNode
    {
        $node = $this;
        while ($node !== null) {
            for ($i = 0; $i < count($node->keys); $i++) {
                if ($value == $node->keys[$i]) {
                    return $node;
                }
                if ($value < $node->keys[$i]) {
                    if (!$node->leaf) {
                        if ($i < count($node->children)) {
                            $node = $node->children[$i];
                        } else {
                            return null;
                        }
                        break;
                    } else {
                        return null;
                    }
                } elseif ($i == (count($node->keys) - 1)) {
                    // лист или последний ключ без потомка: искать больше негде
                    if ($node->leaf) {
                        return null;
                    }

                    if (($i + 1) < count($node->children)) {
                        $node = $node->children[$i + 1];
                    } else {
                        return null;
                    }
                    break;
                }
            }
            if ($node === null) {
                break;
            }
        }

        return null;
    }
}

$root = new BTreeNode(20);
$root->keys = [20, 40];
foreach ([[5, 10], [25, 30], [45, 50]] as $keys) {
    $child = new BTreeNode($keys[0], $root);
    $child->keys = $keys;
    $child->leaf = true;
    $root->children[] = $child;
}
foreach ([20, 30, 35, 1, 50, 60] as $value) {
    echo (int) ($root->findNode($value) !== null) . "\n";
}
