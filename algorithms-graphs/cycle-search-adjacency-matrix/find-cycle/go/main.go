package main

import (
	"errors"
	"fmt"
	"slices"
	"strings"
)

const (
	white = iota
	gray
	black
)

type Graph struct {
	Vertices []string
	Size     int
	Edges    [][]bool
}

func NewGraph(vertices []string) *Graph {
	edges := make([][]bool, len(vertices))

	for i := range edges {
		edges[i] = make([]bool, len(vertices))
	}

	return &Graph{Vertices: vertices, Size: len(vertices), Edges: edges}
}

func (graph *Graph) AddEdge(value1, value2 string) error {
	row := slices.Index(graph.Vertices, value1)
	column := slices.Index(graph.Vertices, value2)

	if row == -1 || column == -1 {
		return errors.New("one or both vertices not found")
	}

	graph.Edges[row][column] = true

	return nil
}

func (graph *Graph) FindCycle() []string {
	colors := make([]int, graph.Size)

	var visit func(i int) []string

	visit = func(i int) []string {
		if colors[i] == gray {
			return []string{graph.Vertices[i]} // старт цикла
		}

		if colors[i] == black {
			return nil
		}

		colors[i] = gray

		for j := 0; j < graph.Size; j++ {
			if !graph.Edges[i][j] {
				continue
			}

			result := visit(j)

			if result != nil {
				// замкнуть цикл, если мы вернулись к стартовой вершине
				if result[0] == graph.Vertices[i] {
					return result
				}

				return append(result, graph.Vertices[i])
			}
		}

		colors[i] = black

		return nil
	}

	for i := 0; i < graph.Size; i++ {
		result := visit(i)

		if result != nil {
			slices.Reverse(result) // чтобы путь шел по порядку

			return result
		}
	}

	return nil // цикла нет
}

func main() {
	graph := NewGraph([]string{"0", "1", "2", "3", "4", "5", "6"})
	edges := [][2]string{{"0", "1"}, {"1", "2"}, {"1", "5"}, {"2", "3"}, {"2", "4"}, {"5", "6"}, {"6", "0"}}
	for _, edge := range edges {
		if err := graph.AddEdge(edge[0], edge[1]); err != nil {
			panic(err)
		}
	}

	cycle := graph.FindCycle() // [1 5 6 0]
	fmt.Println(strings.Join(cycle, ","))
}
