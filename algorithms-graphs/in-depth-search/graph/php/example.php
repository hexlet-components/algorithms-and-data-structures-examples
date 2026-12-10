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

$novosibirsk = $graph->getVertex('Новосибирск');
assert($novosibirsk !== null);
$races = $novosibirsk->adjacentVertices;
print_r($races[0]->value); // => 'Москва'
