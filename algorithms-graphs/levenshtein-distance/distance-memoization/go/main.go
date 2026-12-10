package main

import (
	"fmt"
	"slices"
)

func fastDistance(word1, word2 string) int {
	letters1 := []rune(word1)
	letters2 := []rune(word2)
	cache := map[string]int{}

	var recursive func(index1, index2 int) int

	recursive = func(index1, index2 int) int {
		if index1 == len(letters1) && index2 == len(letters2) {
			return 0
		}

		key := fmt.Sprintf("%d:%d", index1, index2)

		if result, ok := cache[key]; ok {
			return result
		}

		subDistances := []int{}

		if index1 < len(letters1) && index2 < len(letters2) {
			if letters1[index1] == letters2[index2] {
				subDistances = append(subDistances, recursive(index1+1, index2+1))
			} else {
				subDistances = append(subDistances, 1+recursive(index1+1, index2+1))
			}
		}

		if index1 < len(letters1) {
			subDistances = append(subDistances, 1+recursive(index1+1, index2))
		}

		if index2 < len(letters2) {
			subDistances = append(subDistances, 1+recursive(index1, index2+1))
		}

		cache[key] = slices.Min(subDistances)

		return cache[key]
	}

	return recursive(0, 0)
}

func main() {
	fmt.Println(fastDistance("вход", "вдох"))   // 2
	fmt.Println(fastDistance("ввход", "выдох")) // 3
	fmt.Println(fastDistance("муха", "слон"))   // 4
}
