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

    private function recursiveDepthFirstSearch(string $current, string $end, array &$visited, array &$routes): void
    {
        $visited[] = $current;

        if ($current === $end) {
            $routes[] = implode('-', $visited);
        } else {
            $vertex = $this->getVertex($current);
            assert($vertex !== null);
            $neighbours = $vertex->adjacentVertices;

            foreach ($neighbours as $neighbour) {
                if (!in_array($neighbour->value, $visited, true)) {
                    $this->recursiveDepthFirstSearch($neighbour->value, $end, $visited, $routes);
                }
            }
        }

        array_pop($visited);
    }

    public function dfs(string $start, string $end): array
    {
        $visited = [];
        $routes = [];

        $this->recursiveDepthFirstSearch($start, $end, $visited, $routes);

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

echo implode(', ', $graph->dfs('Новосибирск', 'Калининград')) . "\n";
