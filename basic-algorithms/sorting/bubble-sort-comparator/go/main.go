package main

import (
	"fmt"
	"strings"
)

func compareByPrice(item1, item2 map[string]any) int {
	price1 := item1["price"].(int)
	price2 := item2["price"].(int)

	if price1 < price2 {
		return -1
	} else if price1 == price2 {
		return 0
	} else {
		return 1
	}
}

func compareByRating(item1, item2 map[string]any) int {
	rating1 := item1["rating"].(float64)
	rating2 := item2["rating"].(float64)

	if rating1 < rating2 {
		return -1
	} else if rating1 == rating2 {
		return 0
	} else {
		return 1
	}
}

func bubbleSort(items []map[string]any, comparator func(map[string]any, map[string]any) int) {
	for limit := len(items) - 1; limit > 0; limit-- {
		for i := 0; i < limit; i++ {
			if comparator(items[i], items[i+1]) > 0 {
				temporary := items[i]
				items[i] = items[i+1]
				items[i+1] = temporary
			}
		}
	}
}

func names(items []map[string]any) string {
	result := make([]string, len(items))
	for i, item := range items {
		result[i] = item["name"].(string)
	}

	return strings.Join(result, ", ")
}

func main() {
	products := []map[string]any{
		{"name": "Телевизор", "price": 100000, "rating": 9.1},
		{"name": "Холодильник", "price": 20000, "rating": 8.3},
		{"name": "Пылесос", "price": 14000, "rating": 7.5},
		{"name": "Стиральная машина", "price": 30000, "rating": 9.2},
		{"name": "Миелофон", "price": 200000, "rating": 8.7},
		{"name": "Микроволновка", "price": 7000, "rating": 8.2},
		{"name": "Проигрыватель", "price": 20000, "rating": 9.0},
		{"name": "Посудомоечная машина", "price": 80000, "rating": 7.8},
		{"name": "Мультиварка", "price": 5000, "rating": 7.1},
	}

	bubbleSort(products, compareByPrice)
	fmt.Println(names(products))

	bubbleSort(products, compareByRating)
	fmt.Println(names(products))
}
