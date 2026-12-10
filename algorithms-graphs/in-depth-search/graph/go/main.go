package main

import (
	"fmt"
)

type Vertex struct {
	Value            string
	AdjacentVertices []*Vertex
}

func (vertex *Vertex) AddLink(other *Vertex) {
	if vertex.IsLinked(other) {
		return
	}

	vertex.AdjacentVertices = append(vertex.AdjacentVertices, other)
	other.AdjacentVertices = append(other.AdjacentVertices, vertex)
}

func (vertex *Vertex) IsLinked(other *Vertex) bool {
	for _, adjacent := range vertex.AdjacentVertices {
		if adjacent == other {
			return true
		}
	}

	return false
}

type Graph struct {
	Vertices []*Vertex
}

func (graph *Graph) GetVertex(value string) *Vertex {
	for _, vertex := range graph.Vertices {
		if vertex.Value == value {
			return vertex
		}
	}

	return nil
}

func (graph *Graph) AddVertex(value string) {
	if graph.GetVertex(value) == nil {
		graph.Vertices = append(graph.Vertices, &Vertex{Value: value})
	}
}

func (graph *Graph) AddEdge(value1 string, value2 string) {
	vertex1 := graph.GetVertex(value1)
	vertex2 := graph.GetVertex(value2)

	if vertex1 != nil && vertex2 != nil {
		vertex1.AddLink(vertex2)
	}
}

func main() {
	graph := &Graph{}

	graph.AddVertex("Москва")
	graph.AddVertex("Санкт Петербург")
	graph.AddVertex("Калининград")
	graph.AddVertex("Омск")
	graph.AddVertex("Новосибирск")
	graph.AddVertex("Якутск")

	graph.AddEdge("Санкт Петербург", "Калининград")
	graph.AddEdge("Калининград", "Москва")
	graph.AddEdge("Калининград", "Якутск")
	graph.AddEdge("Москва", "Якутск")
	graph.AddEdge("Москва", "Омск")
	graph.AddEdge("Москва", "Новосибирск")
	graph.AddEdge("Омск", "Новосибирск")

	races := graph.GetVertex("Новосибирск").AdjacentVertices
	fmt.Println(races[0].Value) // => "Москва"
}
