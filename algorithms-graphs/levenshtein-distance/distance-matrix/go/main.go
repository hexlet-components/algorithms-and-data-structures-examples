package main

import (
	"fmt"
)

func levenstein(word1, word2 string) int {
	letters1 := []rune(word1)
	letters2 := []rune(word2)

	matrix := make([][]int, len(letters1)+1)
	matrix[0] = make([]int, len(letters2)+1)

	for i := 0; i <= len(letters2); i++ {
		matrix[0][i] = i
	}

	for i := 1; i <= len(letters1); i++ {
		matrix[i] = make([]int, len(letters2)+1)
		matrix[i][0] = i
	}

	for i := 1; i <= len(letters1); i++ {
		for j := 1; j <= len(letters2); j++ {
			ins := 1 + matrix[i][j-1]
			del := 1 + matrix[i-1][j]
			sub := matrix[i-1][j-1]

			if letters1[i-1] != letters2[j-1] {
				sub++
			}

			matrix[i][j] = min(ins, del, sub)
		}
	}

	return matrix[len(letters1)][len(letters2)]
}

func main() {
	fmt.Println(levenstein("вход", "вдох"))   // 2
	fmt.Println(levenstein("ввход", "выдох")) // 3
	fmt.Println(levenstein("муха", "слон"))   // 4
}
