package main

import "fmt"

var stopWords = []string{"а", "без", "ближе", "браво", "бы", "вам", "вас", "весь", "во", "все", "всего", "вы"}

func isStopWord(candidate string) bool {
	// индекс первого элемента области поиска
	first := 0
	// индекс последнего элемента области поиска
	last := len(stopWords) - 1

	// пока область поиска не пуста
	for first <= last {
		// индекс среднего элемента области поиска
		middle := (first + last) / 2

		if candidate == stopWords[middle] {
			// если нашли слово-кандидат, поиск завершается удачно
			return true
		}

		if candidate < stopWords[middle] {
			// если кандидат меньше, отбрасываем правую половину
			last = middle - 1
		} else {
			// если кандидат больше, отбрасываем левую половину
			first = middle + 1
		}
	}

	return false
}

func main() {
	fmt.Println(isStopWord("вас"))
	fmt.Println(isStopWord("привет"))
}
