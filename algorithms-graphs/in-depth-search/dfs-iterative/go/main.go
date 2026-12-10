package main

import (
	"fmt"
	"slices"
	"strings"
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

type stackItem struct {
	Current *Vertex
	Visited []string
}

func (graph *Graph) IterativeDfs(startValue, endValue string) []string {
	routes := []string{}
	vertices := []stackItem{{Current: graph.GetVertex(startValue)}}

	for len(vertices) > 0 {
		top := vertices[len(vertices)-1]
		vertices = vertices[:len(vertices)-1]

		visited := append(slices.Clone(top.Visited), top.Current.Value)

		if top.Current.Value == endValue {
			routes = append(routes, strings.Join(visited, "-"))

			continue
		}

		for _, neighbour := range top.Current.AdjacentVertices {
			if !slices.Contains(visited, neighbour.Value) {
				vertices = append(vertices, stackItem{Current: neighbour, Visited: visited})
			}
		}
	}

	return routes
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

	fmt.Println(strings.Join(graph.IterativeDfs("Новосибирск", "Калининград"), ", "))
}
