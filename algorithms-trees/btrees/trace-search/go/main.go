package main

import (
	"fmt"
	"strings"
)

type BTreeNode struct {
	Leaf     bool         // Флаг, который показывает, что текущий узел является листовым
	Keys     []int        // Массив ключей (полезной нагрузки) узла
	Parent   *BTreeNode   // Ссылка на родителя
	Children []*BTreeNode // Массив дочерних узлов
}

func traceSearch(node *BTreeNode, value int) bool {
	for node != nil {
		index := 0
		for index < len(node.Keys) && node.Keys[index] < value {
			index++
		}
		keys := strings.Fields(strings.Trim(fmt.Sprint(node.Keys), "[]"))
		fmt.Println(strings.Join(keys, ","), index)
		if index < len(node.Keys) && node.Keys[index] == value {
			return true
		}
		if node.Leaf {
			return false
		}
		node = node.Children[index]
	}
	return false
}

func main() {
	root := &BTreeNode{Keys: []int{20, 40}}
	for _, keys := range [][]int{{5, 10}, {25, 30}, {45, 50}} {
		child := &BTreeNode{Keys: keys, Leaf: true, Parent: root}
		root.Children = append(root.Children, child)
	}
	found30 := traceSearch(root, 30)
	if found30 {
		fmt.Println(1)
	} else {
		fmt.Println(0)
	}
	found35 := traceSearch(root, 35)
	if found35 {
		fmt.Println(1)
	} else {
		fmt.Println(0)
	}
}
