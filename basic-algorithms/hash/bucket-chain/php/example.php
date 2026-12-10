<?php

declare(strict_types=1);

class DemoEntry
{
    public function __construct(
        public int $key,
        public string $value,
        public ?DemoEntry $next = null,
    ) {}
}

/**
 * @param list<?DemoEntry> $buckets
 */
function lookup(array $buckets, int $key): string
{
    $current = $buckets[$key % count($buckets)];
    while ($current !== null) {
        if ($current->key === $key) {
            return $current->value;
        }
        $current = $current->next;
    }
    return 'none';
}

$lines = [];
$buckets = array_fill(0, 4, null);
$buckets[1] = new DemoEntry(1, 'one', new DemoEntry(5, 'five', new DemoEntry(9, 'nine')));
foreach ([5, 13, 2] as $key) {
    $lines[] = lookup($buckets, $key);
}
echo implode("\n", $lines) . "\n";
