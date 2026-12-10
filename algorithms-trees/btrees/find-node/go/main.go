package main

import "fmt"

type BTreeNode struct {
	Leaf     bool         // Флаг, который показывает, что текущий узел является листовым
	Keys     []int        // Массив ключей (полезной нагрузки) узла
	Parent   *BTreeNode   // Ссылка на родителя
	Children []*BTreeNode // Массив дочерних узлов
}

func (node *BTreeNode) FindNode(value int) *BTreeNode {
	for node != nil { // Проходимся по всем узлам
		var nextNode *BTreeNode

		for i, key := range node.Keys { // Проверяем ключи
			if value == key {
				return node
			}

			if value < key {
				if node.Leaf || i >= len(node.Children) {
					return nil
				}

				nextNode = node.Children[i]

				break
			}

			if i == len(node.Keys)-1 && !node.Leaf {
				if i+1 >= len(node.Children) {
					return nil
				}

				nextNode = node.Children[i+1]
			}
		}

		node = nextNode
	}

	return nil
}

func main() {
	root := &BTreeNode{Keys: []int{20, 40}}
	for _, keys := range [][]int{{5, 10}, {25, 30}, {45, 50}} {
		child := &BTreeNode{Keys: keys, Leaf: true, Parent: root}
		root.Children = append(root.Children, child)
	}
	for _, value := range []int{20, 30, 35, 1, 50, 60} {
		if root.FindNode(value) != nil {
			fmt.Println(1)
		} else {
			fmt.Println(0)
		}
	}
}
