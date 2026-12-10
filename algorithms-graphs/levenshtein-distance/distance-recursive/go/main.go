package main

import (
	"fmt"
	"slices"
)

func distance(word1, word2 string) int {
	letters1 := []rune(word1)
	letters2 := []rune(word2)

	var recursive func(index1, index2 int) int

	recursive = func(index1, index2 int) int {
		if index1 == len(letters1) && index2 == len(letters2) {
			return 0
		}

		subDistances := []int{}

		// Комментарии с вопросом — это конструкции с `if`
		// Алгоритм проверяет, можно ли сделать замену, вставку или удаление
		// Если можно, то код выполняется

		// Замена?
		if index1 < len(letters1) && index2 < len(letters2) {
			if letters1[index1] == letters2[index2] {
				subDistances = append(subDistances, recursive(index1+1, index2+1))
			} else {
				subDistances = append(subDistances, 1+recursive(index1+1, index2+1))
			}
		}

		// Удаление?
		if index1 < len(letters1) {
			subDistances = append(subDistances, 1+recursive(index1+1, index2))
		}

		// Вставка?
		if index2 < len(letters2) {
			subDistances = append(subDistances, 1+recursive(index1, index2+1))
		}

		return slices.Min(subDistances)
	}

	return recursive(0, 0)
}

func main() {
	fmt.Println(distance("вход", "вдох"))   // 2
	fmt.Println(distance("ввход", "выдох")) // 3
	fmt.Println(distance("муха", "слон"))   // 4
}
