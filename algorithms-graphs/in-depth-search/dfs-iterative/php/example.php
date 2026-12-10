<?php

declare(strict_types=1);

class Vertex
{
    public array $adjacentVertices = [];

    public function __construct(
        public string $value,
    ) {}

    public function addLink(Vertex $vertex): void
    {
        if (!$this->isLinked($vertex)) {
            $this->adjacentVertices[] = $vertex;
            $vertex->adjacentVertices[] = $this;
        }
    }

    public function isLinked(Vertex $vertex): bool
    {
        return in_array($vertex, $this->adjacentVertices, true);
    }
}

class Graph
{
    public array $vertices = [];

    public function getVertex(string $value): ?Vertex
    {
        foreach ($this->vertices as $vertex) {
            if ($vertex->value === $value) {
                return $vertex;
            }
        }

        return null;
    }

    public function addVertex(string $value): void
    {
        if ($this->getVertex($value) === null) {
            $this->vertices[] = new Vertex($value);
        }
    }

    public function addEdge(string $value1, string $value2): void
    {
        $vertex1 = $this->getVertex($value1);
        $vertex2 = $this->getVertex($value2);

        if ($vertex1 !== null && $vertex2 !== null) {
            $vertex1->addLink($vertex2);
        }
    }

    public function iterativeDfs(string $startValue, string $endValue): array
    {
        $start = $this->getVertex($startValue);
        $routes = [];
        $vertices = [['current' => $start, 'visited' => []]];

        while (count($vertices) > 0) {
            $top = array_pop($vertices);
            $current = $top['current'];
            assert($current instanceof Vertex);
            $visited = array_merge($top['visited'], [$current->value]);

            if ($current->value === $endValue) {
                $routes[] = implode('-', $visited);
            } else {
                foreach ($current->adjacentVertices as $neighbour) {
                    if (!in_array($neighbour->value, $visited, true)) {
                        $vertices[] = ['current' => $neighbour, 'visited' => $visited];
                    }
                }
            }
        }

        return $routes;
    }
}

$graph = new Graph();

$graph->addVertex('Москва');
$graph->addVertex('Санкт Петербург');
$graph->addVertex('Калининград');
$graph->addVertex('Омск');
$graph->addVertex('Новосибирск');
$graph->addVertex('Якутск');

$graph->addEdge('Санкт Петербург', 'Калининград');
$graph->addEdge('Калининград', 'Москва');
$graph->addEdge('Калининград', 'Якутск');
$graph->addEdge('Москва', 'Якутск');
$graph->addEdge('Москва', 'Омск');
$graph->addEdge('Москва', 'Новосибирск');
$graph->addEdge('Омск', 'Новосибирск');

echo implode(', ', $graph->iterativeDfs('Новосибирск', 'Калининград')) . "\n";
