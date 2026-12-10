package main

import (
	"cmp"
	"fmt"
	"math"
	"slices"
)

type KDTreeNode struct {
	Obj       map[string]float64
	Dimension int
	Right     *KDTreeNode
	Left      *KDTreeNode
	Parent    *KDTreeNode
}

func BuildTree(points []map[string]float64, depth int, dimensions []string, parent *KDTreeNode) *KDTreeNode {
	dim := depth % len(dimensions)

	if len(points) == 0 {
		return nil
	}

	if len(points) == 1 {
		return &KDTreeNode{Obj: points[0], Dimension: dim, Parent: parent}
	}

	sorted := slices.Clone(points)
	slices.SortFunc(sorted, func(a, b map[string]float64) int {
		return cmp.Compare(a[dimensions[dim]], b[dimensions[dim]])
	})

	median := len(sorted) / 2
	node := &KDTreeNode{Obj: sorted[median], Dimension: dim, Parent: parent}
	node.Left = BuildTree(sorted[:median], depth+1, dimensions, node)
	node.Right = BuildTree(sorted[median+1:], depth+1, dimensions, node)

	return node
}

// ось узла хранится номером, поэтому имя оси берется из списка измерений
var dimensions = []string{"x", "y"}

func (node *KDTreeNode) InsertNode(value map[string]float64) {
	if node.hasPoint(value, node) {
		return
	}
	node.insertNodeInto(value, node)
}

func (node *KDTreeNode) insertNodeInto(value map[string]float64, parentNode *KDTreeNode) {
	axis := dimensions[parentNode.Dimension]
	nextDimension := (parentNode.Dimension + 1) % len(dimensions)

	if value[axis] < parentNode.Obj[axis] {
		if parentNode.Left == nil {
			parentNode.Left = &KDTreeNode{Obj: value, Dimension: nextDimension, Parent: parentNode}
		} else {
			node.insertNodeInto(value, parentNode.Left)
		}

		return
	}

	if parentNode.Right == nil {
		parentNode.Right = &KDTreeNode{Obj: value, Dimension: nextDimension, Parent: parentNode}
	} else {
		node.insertNodeInto(value, parentNode.Right)
	}
}

func (node *KDTreeNode) hasPoint(value map[string]float64, current *KDTreeNode) bool {
	if current == nil {
		return false
	}
	if value["x"] == current.Obj["x"] && value["y"] == current.Obj["y"] {
		return true
	}
	axis := dimensions[current.Dimension]
	if value[axis] < current.Obj[axis] {
		return node.hasPoint(value, current.Left)
	}
	if value[axis] > current.Obj[axis] {
		return node.hasPoint(value, current.Right)
	}
	return node.hasPoint(value, current.Left) || node.hasPoint(value, current.Right)
}

func (node *KDTreeNode) RemoveNode(value map[string]float64) *KDTreeNode {
	return node.removePoint(value, node)
}

func (node *KDTreeNode) findMin(current *KDTreeNode, dimension int) *KDTreeNode {
	if current == nil {
		return nil
	}
	if current.Dimension == dimension {
		if current.Left == nil {
			return current
		}
		return node.findMin(current.Left, dimension)
	}
	axis := dimensions[dimension]
	best := current
	for _, child := range []*KDTreeNode{current.Left, current.Right} {
		candidate := node.findMin(child, dimension)
		if candidate != nil && candidate.Obj[axis] < best.Obj[axis] {
			best = candidate
		}
	}
	return best
}

func (node *KDTreeNode) removePoint(value map[string]float64, current *KDTreeNode) *KDTreeNode {
	if current == nil {
		return nil
	}
	axis := dimensions[current.Dimension]
	if value["x"] == current.Obj["x"] && value["y"] == current.Obj["y"] {
		if current.Right != nil {
			replacement := node.findMin(current.Right, current.Dimension)
			current.Obj = replacement.Obj
			current.Right = node.removePoint(replacement.Obj, current.Right)
		} else if current.Left != nil {
			replacement := node.findMin(current.Left, current.Dimension)
			current.Obj = replacement.Obj
			current.Right = node.removePoint(replacement.Obj, current.Left)
			current.Left = nil
		} else {
			return nil
		}
	} else {
		if value[axis] <= current.Obj[axis] {
			current.Left = node.removePoint(value, current.Left)
		}
		if value[axis] >= current.Obj[axis] {
			current.Right = node.removePoint(value, current.Right)
		}
	}
	if current.Left != nil {
		current.Left.Parent = current
	}
	if current.Right != nil {
		current.Right.Parent = current
	}
	return current
}

func metric(point1, point2 map[string]float64) float64 {
	return math.Sqrt(math.Pow(point1["x"]-point2["x"], 2) + math.Pow(point1["y"]-point2["y"], 2))
}

type bestNode struct {
	Obj      map[string]float64
	Distance float64
}

func (node *KDTreeNode) NearestSearch(point map[string]float64, current *KDTreeNode, bestNodes *[]bestNode, maxNodes int) {
	if current == nil || maxNodes <= 0 {
		return // Достигнут конец дерева
	}

	// Расстояние между искомой точкой и текущим узлом дерева
	ownDistance := metric(point, current.Obj)

	worst := func() float64 { return (*bestNodes)[len(*bestNodes)-1].Distance }

	if len(*bestNodes) < maxNodes || ownDistance < worst() {
		if len(*bestNodes) == maxNodes {
			*bestNodes = (*bestNodes)[:len(*bestNodes)-1] // Удаляем последний, если список лучших узлов заполнен
		}

		*bestNodes = append(*bestNodes, bestNode{Obj: current.Obj, Distance: ownDistance})

		// Сортируем список лучших узлов по расстоянию
		slices.SortFunc(*bestNodes, func(a, b bestNode) int {
			return cmp.Compare(a.Distance, b.Distance)
		})
	}

	axis := dimensions[current.Dimension]

	// Расстояние до секущей линии узла. Если оно меньше худшего из найденных,
	// сосед ближе может лежать и во втором поддереве
	axisDistance := math.Abs(point[axis] - current.Obj[axis])

	bestChild, otherChild := current.Right, current.Left

	if point[axis] < current.Obj[axis] {
		bestChild, otherChild = current.Left, current.Right
	}

	node.NearestSearch(point, bestChild, bestNodes, maxNodes) // Рекурсивно ищем в ближайшем поддереве

	if len(*bestNodes) < maxNodes || axisDistance <= worst() {
		node.NearestSearch(point, otherChild, bestNodes, maxNodes) // Поиск в другом поддереве, если необходимо
	}
}

func main() {
	points := []map[string]float64{{"x": 5, "y": 5}, {"x": 3, "y": 4}, {"x": 7, "y": 2}, {"x": 6, "y": 8}, {"x": 8, "y": 6}}
	tree := BuildTree(points, 0, []string{"x", "y"}, nil)
	tree = tree.RemoveNode(map[string]float64{"x": 6, "y": 99})
	fmt.Println(tree.Obj["x"], tree.Obj["y"], tree.Dimension)
	tree = tree.RemoveNode(map[string]float64{"x": 6, "y": 8})
	fmt.Println(tree.Obj["x"], tree.Obj["y"], tree.Dimension)
	tree.InsertNode(map[string]float64{"x": 6, "y": 1})
	best := []bestNode{}
	tree.NearestSearch(map[string]float64{"x": 6, "y": 0}, tree, &best, 1)
	fmt.Println(best[0].Obj["x"], best[0].Obj["y"])
}
