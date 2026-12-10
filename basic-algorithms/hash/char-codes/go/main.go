package main

import "fmt"

func main() {
	capital := "Мадрид"

	for _, char := range capital {
		fmt.Println(char)
	}
	// => 1052
	// => 1072
	// => 1076
	// => 1088
	// => 1080
	// => 1076
}
