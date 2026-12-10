<?php

declare(strict_types=1);

class Graph
{
    public array $vertices;

    public int $size;

    public array $edges;

    public function __construct(array $vertices)
    {
        $this->vertices = $vertices;
        $this->size = count($vertices);
        $this->edges = array_fill(0, $this->size, array_fill(0, $this->size, null));
    }

    public function addEdge(string $value1, string $value2, int $weight): void
    {
        $row = array_search($value1, $this->vertices, true);
        $column = array_search($value2, $this->vertices, true);

        $this->edges[$row][$column] = $weight;
        $this->edges[$column][$row] = $weight;
    }

    public function tsp(): ?Route
    {
        $seen = [];
        $min = null;

        $bruteforce = function (int $i, Route $current) use (&$bruteforce, &$seen, &$min): void {
            $seen[$i] = true;

            if (count($seen) === $this->size) {
                $weight = $this->edges[$i][0];

                if ($weight !== null) {
                    $route = $current->add($this->vertices[0], $weight);

                    if ($min === null || $min->weight > $route->weight) {
                        $min = $route;
                    }
                }
            } else {
                foreach ($this->edges[$i] as $j => $weight) {
                    if ($weight !== null && !isset($seen[$j])) {
                        $bruteforce($j, $current->add($this->vertices[$j], $weight));
                    }
                }
            }

            unset($seen[$i]);
        };

        $bruteforce(0, new Route([$this->vertices[0]], 0));

        return $min;
    }
}

class Route
{
    public array $vertices;

    public int $weight;

    public function __construct(array $vertices, int $weight)
    {
        $this->vertices = $vertices;
        $this->weight = $weight;
    }

    public function add(string $vertex, int $incWeight): Route
    {
        return new Route(array_merge($this->vertices, [$vertex]), $this->weight + $incWeight);
    }
}

$graph = new Graph(['A', 'B', 'C', 'D', 'E']);
$graph->addEdge('A', 'B', 100);
$graph->addEdge('A', 'C', 162);
$graph->addEdge('A', 'D', 162);
$graph->addEdge('A', 'E', 100);
$graph->addEdge('B', 'C', 100);
$graph->addEdge('B', 'D', 162);
$graph->addEdge('B', 'E', 162);
$graph->addEdge('C', 'D', 100);
$graph->addEdge('C', 'E', 162);
$graph->addEdge('D', 'E', 100);

$route = $graph->tsp();
assert($route !== null);
echo implode(',', $route->vertices) . "\n";
echo $route->weight . "\n";

// Route {
//     vertices: ['A', 'B', 'C', 'D', 'E', 'A'],
//     weight: 500
// }
