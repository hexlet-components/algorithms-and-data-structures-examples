package main

import "fmt"

var stopWords = []string{"ее", "на", "по", "со", "же", "браво", "всего", "я", "итого"}

func isStopWord(candidate string) bool {
	for _, word := range stopWords {
		if word == candidate {
			return true
		}
	}

	return false
}

func main() {
	fmt.Println(isStopWord("итого"))
	fmt.Println(isStopWord("привет"))
}
