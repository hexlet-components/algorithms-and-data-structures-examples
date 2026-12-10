package main

import "fmt"

type BinaryTreeNode struct {
	Left   *BinaryTreeNode // ссылка на левый дочерний узел
	Right  *BinaryTreeNode // ссылка на правый дочерний
	Parent *BinaryTreeNode // ссылка на родителя
	Value  int             // полезная нагрузка
}

func (node *BinaryTreeNode) FindNode(value int) *BinaryTreeNode {
	for node != nil {
		if value == node.Value {
			return node
		}

		if value < node.Value {
			node = node.Left
		} else {
			node = node.Right
		}
	}

	return nil
}

func (node *BinaryTreeNode) InsertNode(value int) {
	node.insertNodeInto(value, node)
}

func (node *BinaryTreeNode) insertNodeInto(value int, parentNode *BinaryTreeNode) {
	if value < parentNode.Value {
		if parentNode.Left == nil {
			parentNode.Left = &BinaryTreeNode{Value: value, Parent: parentNode}
		} else {
			node.insertNodeInto(value, parentNode.Left)
		}
	}

	if value > parentNode.Value {
		if parentNode.Right == nil {
			parentNode.Right = &BinaryTreeNode{Value: value, Parent: parentNode}
		} else {
			node.insertNodeInto(value, parentNode.Right)
		}
	}
}

func (node *BinaryTreeNode) RemoveNode(value int) *BinaryTreeNode {
	return node.removeNodeFrom(value, node)
}

func (node *BinaryTreeNode) removeNodeFrom(value int, current *BinaryTreeNode) *BinaryTreeNode {
	if current == nil {
		return nil
	}

	if value < current.Value {
		current.Left = node.removeNodeFrom(value, current.Left)

		return current
	}

	if value > current.Value {
		current.Right = node.removeNodeFrom(value, current.Right)

		return current
	}

	if current.Left == nil {
		return current.Right
	}

	if current.Right == nil {
		return current.Left
	}

	original := current

	current = current.Right
	for current.Left != nil {
		current = current.Left
	}

	current.Right = node.removeMin(original.Right)
	current.Left = original.Left

	return current
}

func (node *BinaryTreeNode) removeMin(current *BinaryTreeNode) *BinaryTreeNode {
	if current.Left == nil {
		return current.Right
	}

	current.Left = node.removeMin(current.Left)

	return current
}

func printFind(root *BinaryTreeNode, value int) {
	node := root.FindNode(value)
	if node == nil {
		fmt.Println("find", value, "null")
	} else {
		fmt.Println("find", value, node.Value)
	}
}

func main() {
	root := &BinaryTreeNode{Value: 8}
	for _, value := range []int{3, 10, 1, 6, 14, 4, 7, 13} {
		root.InsertNode(value)
	}

	printFind(root, 6)
	printFind(root, 5)
	printFind(root, 13)

	fmt.Println("remove 3")
	root.RemoveNode(3)
	printFind(root, 3)
	printFind(root, 4)
	printFind(root, 1)
	printFind(root, 6)

	fmt.Println("remove 10")
	root.RemoveNode(10)
	printFind(root, 10)
	printFind(root, 14)
	printFind(root, 13)
}
