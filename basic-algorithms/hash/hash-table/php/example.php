<?php

declare(strict_types=1);

require_once __DIR__ . '/LinkedList.php';

class Hash
{
    /** @var list<?LinkedList> */
    public array $table;
    public int $count;

    public function __construct()
    {
        $this->table = [];
        $this->count = 0;
    }

    public function hash(string $s): int
    {
        $k = 65537;
        $m = 2 ** 20;

        $result = 0;
        $power = 1;
        for ($i = 0; $i < mb_strlen($s); $i += 1) {
            $result = ($result + ($power * mb_ord(mb_substr($s, $i, 1)))) % $m;
            $power = ($power * $k) % $m;
        }

        return $result;
    }

    /**
     * @param list<?LinkedList> $table
     */
    public function calculateIndex(array $table, string $key): int
    {
        return $this->hash($key) % count($table);
    }

    public function rebuildTableIfNeed(): void
    {
        if (count($this->table) === 0) {
            $this->table = array_fill(0, 128, null);
        } else {
            $loadFactor = $this->count / count($this->table);
            if ($loadFactor >= 0.8) {
                $newTable = array_fill(0, count($this->table) * 2, null);
                foreach ($this->table as $list) {
                    if ($list === null) {
                        continue;
                    }
                    for ($node = $list->head; $node !== null; $node = $node->next) {
                        /** @var array{key: string, value: int} $pair */
                        $pair = $node->value;
                        $newIndex = $this->calculateIndex($newTable, $pair['key']);
                        if (!isset($newTable[$newIndex])) {
                            $newTable[$newIndex] = new LinkedList();
                        }

                        $newTable[$newIndex]->append($pair);
                    }
                }

                $this->table = $newTable;
            }
        }
    }

    public function set(string $key, int $value): void
    {
        $this->rebuildTableIfNeed();

        $index = $this->calculateIndex($this->table, $key);
        if (!isset($this->table[$index])) {
            $this->table[$index] = new LinkedList();
        }

        for ($node = $this->table[$index]->head; $node !== null; $node = $node->next) {
            /** @var array{key: string, value: int} $pair */
            $pair = $node->value;
            if ($pair['key'] === $key) {
                $node->value = ['key' => $key, 'value' => $value];
                return;
            }
        }

        $this->table[$index]->append(['key' => $key, 'value' => $value]);
        $this->count += 1;
    }

    public function get(string $key): ?int
    {
        if (count($this->table) === 0) {
            return null;
        }
        $index = $this->calculateIndex($this->table, $key);
        if (!isset($this->table[$index])) {
            return null;
        }

        for ($node = $this->table[$index]->head; $node !== null; $node = $node->next) {
            /** @var array{key: string, value: int} $pair */
            $pair = $node->value;
            if ($pair['key'] === $key) {
                return $pair['value'];
            }
        }

        return null;
    }
}

$table = new Hash();
for ($i = 0; $i < 150; $i += 1) {
    $table->set("key$i", $i);
}
$table->set('key7', 700);
echo $table->get('key7'), "\n"; // 700
echo $table->get('key42'), "\n"; // 42
echo $table->get('key149'), "\n"; // 149
echo $table->get('missing') ?? 'none', "\n"; // none
