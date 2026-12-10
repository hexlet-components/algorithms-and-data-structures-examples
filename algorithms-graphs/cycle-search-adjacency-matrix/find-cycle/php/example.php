<?php

declare(strict_types=1);

class Graph
{
    const int WHITE = 0;

    const int GRAY = 1;

    const int BLACK = 2;

    public array $vertices;

    public int $size;

    public array $edges;

    public function __construct(array $vertices)
    {
        $this->vertices = $vertices;
        $this->size = count($vertices);
        $this->edges = array_fill(0, $this->size, array_fill(0, $this->size, false));
    }

    public function addEdge(string $value1, string $value2): void
    {
        $row = array_search($value1, $this->vertices, true);
        $column = array_search($value2, $this->vertices, true);

        if ($row === false || $column === false) {
            throw new Exception('One or both vertices not found');
        }

        $this->edges[$row][$column] = true;
    }

    public function findCycle(): ?array
    {
        $colors = array_fill(0, $this->size, self::WHITE);

        for ($i = 0; $i < $this->size; $i++) {
            $result = $this->visit($i, $colors);

            if ($result !== null) {
                return array_reverse($result); // чтобы путь шел по порядку
            }
        }

        return null; // цикла нет
    }

    private function visit(int $i, array &$colors): ?array
    {
        if ($colors[$i] === self::GRAY) {
            return [$this->vertices[$i]]; // старт цикла
        }

        if ($colors[$i] === self::BLACK) {
            return null;
        }

        $colors[$i] = self::GRAY;

        for ($j = 0; $j < $this->size; $j++) {
            if (!$this->edges[$i][$j]) {
                continue;
            }

            $result = $this->visit($j, $colors);

            if ($result !== null) {
                // замкнуть цикл, если мы вернулись к стартовой вершине
                if ($result[0] === $this->vertices[$i]) {
                    return $result;
                }

                return array_merge($result, [$this->vertices[$i]]);
            }
        }

        $colors[$i] = self::BLACK;

        return null;
    }
}

$graph = new Graph(['0', '1', '2', '3', '4', '5', '6']);
$graph->addEdge('0', '1');
$graph->addEdge('1', '2');
$graph->addEdge('1', '5');
$graph->addEdge('2', '3');
$graph->addEdge('2', '4');
$graph->addEdge('5', '6');
$graph->addEdge('6', '0');

$cycle = $graph->findCycle(); // ['1', '5', '6', '0']
assert($cycle !== null);
echo implode(',', $cycle) . "\n";
