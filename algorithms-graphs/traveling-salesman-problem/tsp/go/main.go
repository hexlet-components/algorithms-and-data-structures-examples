package main

import (
	"fmt"
	"slices"
	"strings"
)

// в go у int нет значения null, поэтому отсутствие ребра кодируется константой
const noEdge = -1

type Graph struct {
	Vertices []string
	Size     int
	Edges    [][]int
}

func NewGraph(vertices []string) *Graph {
	edges := make([][]int, len(vertices))

	for i := range edges {
		edges[i] = make([]int, len(vertices))

		for j := range edges[i] {
			edges[i][j] = noEdge
		}
	}

	return &Graph{Vertices: vertices, Size: len(vertices), Edges: edges}
}

func (graph *Graph) AddEdge(value1, value2 string, weight int) {
	row := slices.Index(graph.Vertices, value1)
	column := slices.Index(graph.Vertices, value2)

	graph.Edges[row][column] = weight
	graph.Edges[column][row] = weight
}

type Route struct {
	Vertices []string
	Weight   int
}

func (route Route) Add(vertex string, incWeight int) Route {
	return Route{
		Vertices: append(slices.Clone(route.Vertices), vertex),
		Weight:   route.Weight + incWeight,
	}
}

func (graph *Graph) Tsp() *Route {
	seen := map[int]bool{}

	var min *Route

	var bruteforce func(i int, current Route)

	bruteforce = func(i int, current Route) {
		seen[i] = true

		if len(seen) == graph.Size {
			weight := graph.Edges[i][0]

			if weight != noEdge {
				route := current.Add(graph.Vertices[0], weight)

				if min == nil || min.Weight > route.Weight {
					min = &route
				}
			}
		} else {
			for j, weight := range graph.Edges[i] {
				if weight != noEdge && !seen[j] {
					bruteforce(j, current.Add(graph.Vertices[j], weight))
				}
			}
		}

		delete(seen, i)
	}

	bruteforce(0, Route{Vertices: []string{graph.Vertices[0]}})

	return min
}

func main() {
	graph := NewGraph([]string{"A", "B", "C", "D", "E"})
	graph.AddEdge("A", "B", 100)
	graph.AddEdge("A", "C", 162)
	graph.AddEdge("A", "D", 162)
	graph.AddEdge("A", "E", 100)
	graph.AddEdge("B", "C", 100)
	graph.AddEdge("B", "D", 162)
	graph.AddEdge("B", "E", 162)
	graph.AddEdge("C", "D", 100)
	graph.AddEdge("C", "E", 162)
	graph.AddEdge("D", "E", 100)

	route := graph.Tsp()
	fmt.Println(strings.Join(route.Vertices, ","))
	fmt.Println(route.Weight)
	// &{Vertices: [A B C D E A] Weight: 500}
}
