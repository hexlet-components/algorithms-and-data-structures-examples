package main

import (
	"fmt"
	"strings"
)

func shortestPath(graph [][]int, start, goal int) []int {
	parent := make([]int, len(graph))
	for i := range parent {
		parent[i] = -1
	}
	queue := []int{start}
	parent[start] = start
	for head := 0; head < len(queue); head++ {
		vertex := queue[head]
		for _, next := range graph[vertex] {
			if parent[next] != -1 {
				continue
			}
			parent[next] = vertex
			queue = append(queue, next)
		}
	}
	if parent[goal] == -1 {
		return []int{}
	}
	path := []int{goal}
	for path[len(path)-1] != start {
		path = append(path, parent[path[len(path)-1]])
	}
	for i, j := 0, len(path)-1; i < j; i, j = i+1, j-1 {
		path[i], path[j] = path[j], path[i]
	}
	return path
}

func main() {
	graph := [][]int{{1, 2}, {3}, {3}, {}, {}}
	rows := [][]int{shortestPath(graph, 0, 3), {len(shortestPath(graph, 0, 4))}, shortestPath(graph, 2, 2)}
	lines := []string{}
	for _, row := range rows {
		values := make([]string, len(row))
		for i, value := range row {
			values[i] = fmt.Sprint(value)
		}
		lines = append(lines, strings.Join(values, ","))
	}
	output := strings.Join(lines, "\n")
	fmt.Println(output)
	if output != "0,1,3\n0\n2" {
		panic("Unexpected result")
	}
}
