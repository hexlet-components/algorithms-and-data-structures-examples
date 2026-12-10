package main

import (
	"fmt"
	"slices"
	"strings"
)

type Valuable struct {
	Name   string
	Weight float64
	Price  float64
}

type Decision struct {
	Names     []string
	SumPrice  float64
	SumWeight float64
}

func backpack(valuables []Valuable, maxWeight float64) Decision {
	seen := []Valuable{}
	result := Decision{Names: []string{}}

	var bruteforce func(sumPrice, sumWeight float64)

	bruteforce = func(sumPrice, sumWeight float64) {
		isLeaf := true

		for _, val := range valuables {
			if slices.Contains(seen, val) {
				continue
			}

			if val.Weight+sumWeight > maxWeight {
				continue
			}

			isLeaf = false
			seen = append(seen, val)
			bruteforce(sumPrice+val.Price, sumWeight+val.Weight)
			seen = seen[:len(seen)-1]
		}

		if isLeaf && sumPrice >= result.SumPrice {
			result.SumPrice = sumPrice
			result.SumWeight = sumWeight
			result.Names = []string{}

			for _, val := range seen {
				result.Names = append(result.Names, val.Name)
			}
		}
	}

	bruteforce(0.0, 0.0)

	return result
}

func main() {
	valuables := []Valuable{
		{Name: "Корона", Weight: 1.5, Price: 150000},
		{Name: "Кувшинчик", Weight: 4, Price: 60000},
		{Name: "Кувшин", Weight: 8, Price: 80000},
		{Name: "Шкатулка", Weight: 2, Price: 40000},
		{Name: "Сундучок", Weight: 8, Price: 90000},
		{Name: "Сундук", Weight: 12, Price: 120000},
		{Name: "Диадема", Weight: 1.2, Price: 70000},
		{Name: "Горшок с монетами", Weight: 3, Price: 40000},
		{Name: "Сабля", Weight: 8, Price: 90000},
		{Name: "Скипетр", Weight: 6, Price: 30000},
	}

	decision := backpack(valuables, 20)
	fmt.Println(strings.Join(decision.Names, ","))
	fmt.Println(decision.SumPrice)
	fmt.Println(decision.SumWeight)
	// Names: [Сабля Горшок с монетами Диадема Шкатулка Кувшинчик Корона]
	// SumPrice: 450000
	// SumWeight: 19.7
}
