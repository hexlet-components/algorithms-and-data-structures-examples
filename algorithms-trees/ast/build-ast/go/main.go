package main

import "fmt"

const (
	Argument = "argument"
	Unary    = "unary"
	Multiple = "multiple"
)

type ASTree struct {
	InstructionType string
	Operator        string
	Children        []*ASTree
	Value           any
}

func (tree *ASTree) innerBuildAST(instruction, operator string, args, value any) *ASTree {
	if args == nil && value == nil {
		panic("У узла должно быть значение или дочерние узлы")
	}

	if (args == nil && instruction != Argument) || (value == nil && instruction == Argument) {
		panic("У узла указан некорректный тип")
	}

	tree.Operator = operator
	tree.InstructionType = instruction

	if instruction == Argument {
		tree.Children = nil
		tree.Value = value

		return tree
	}

	tree.Value = nil

	if instruction == Unary {
		tree.Children = []*ASTree{BuildAST(args)}

		return tree
	}

	for _, elem := range args.([]any) {
		tree.Children = append(tree.Children, BuildAST(elem))
	}

	return tree
}

func BuildAST(node any) *ASTree {
	result := &ASTree{}

	list, ok := node.([]any)
	if !ok {
		return result.innerBuildAST(Argument, "", nil, node)
	}

	operator := list[0].(string)
	args := list[1]
	instruction := Unary

	if _, ok := args.([]any); ok {
		instruction = Multiple
	}

	return result.innerBuildAST(instruction, operator, args, nil)
}

func main() {
	structure := []any{"assign", []any{"a", []any{"sum", []any{
		[]any{"multiply", []any{5, 10}},
		[]any{"sqrt", 6},
	}}}}
	tree := BuildAST(structure)

	fmt.Println(tree.InstructionType)   // => multiple
	fmt.Println(tree.Operator)          // => assign
	fmt.Println(len(tree.Children))     // => 2
	fmt.Println(tree.Children[0].Value) // => a
}
