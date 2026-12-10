<?php

declare(strict_types=1);

class Trie
{
    public string $key;

    public array $children;

    public ?Trie $parent;

    public bool $end;

    public function __construct(string $key, ?Trie $parent = null)
    {
        $this->key = $key;
        $this->children = [];
        $this->parent = $parent;
        $this->end = false;
    }

    public function getWord(): string
    {
        $output = [];
        $node = $this;
        while ($node->parent !== null) {
            array_unshift($output, $node->key);
            $node = $node->parent;
        }

        return implode('', $output);
    }

    public function contains(string $word): bool
    {
        $node = $this;
        for ($i = 0; $i < strlen($word); $i++) {
            $char = $word[$i];
            if (isset($node->children[$char])) {
                $node = $node->children[$char];
            } else {
                return false;
            }
        }

        return $node->end;
    }

    public function insert(string $word): void
    {
        $node = $this;
        for ($i = 0; $i < strlen($word); $i++) {
            $char = $word[$i];
            if (!isset($node->children[$char])) {
                $node->children[$char] = new Trie($char, $node);
            }
            $node = $node->children[$char];
            if ($i === (strlen($word) - 1)) {
                $node->end = true;
            }
        }
    }

    public function remove(string $word): void
    {
        $node = $this;
        $findWord = function (Trie $node, string $word, int $index) use (&$findWord): bool {
            if ($index === strlen($word)) {
                if (!$node->end) {
                    return false;
                }
                $node->end = false;

                // ветку отдаём родителю на удаление только если она опустела:
                // иначе с коротким словом пропадут и более длинные
                return empty($node->children);
            }
            if (!isset($node->children[$word[$index]])) {
                return false;
            }
            if ($findWord($node->children[$word[$index]], $word, $index + 1)) {
                unset($node->children[$word[$index]]);

                return !$node->end && empty($node->children);
            }

            return false;
        };
        $findWord($node, $word, 0);
    }

    public function findPrefix(string $prefix): ?Trie
    {
        $node = $this;
        foreach (str_split($prefix) as $char) {
            if (!isset($node->children[$char])) {
                return null;
            }
            $node = $node->children[$char];
        }
        return $node;
    }
}

$trie = new Trie('');
$trie->insert('car');
$trie->insert('cart');
$prefixCa = $trie->findPrefix('ca');
assert($prefixCa !== null, 'префикс есть в дереве');
echo $prefixCa->getWord() . "\n";
$prefixCar = $trie->findPrefix('car');
assert($prefixCar !== null, 'префикс есть в дереве');
echo $prefixCar->getWord() . "\n";
echo (int) $trie->contains('ca') . ' ' . (int) $trie->contains('car') . ' ' . (int) $trie->contains('cart') . "\n";
$trie->remove('car');
$trie->remove('dog');
echo (int) $trie->contains('car') . ' ' . (int) $trie->contains('cart') . "\n";
$prefixCart = $trie->findPrefix('cart');
assert($prefixCart !== null, 'префикс есть в дереве');
echo $prefixCart->getWord() . "\n";
