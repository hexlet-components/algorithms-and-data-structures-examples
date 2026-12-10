package main

import "fmt"

func main() {
	// деление целых чисел дает целое, отдельное округление не нужно
	capitals := make([]string, 100)

	capitals[881/20] = "Вена"
	capitals[1237/20] = "Берлин"
	capitals[1323/20] = "Вильнюс"
	capitals[1614/20] = "Тирана"
	capitals[1167/20] = "Копенгаген"
	capitals[963/20] = "Люксембург"
	capitals[1067/20] = "Минск"
	capitals[1191/20] = "Дублин"
	capitals[1275/20] = "Амстердам"
	capitals[752/20] = "Ватикан"
	capitals[1786/20] = "Рейкьявик"
	capitals[1200/20] = "Варшава"
	capitals[1872/20] = "Будапешт"
	capitals[856/20] = "Мадрид"
	capitals[1147/20] = "Москва"

	getCity := func(year int) string {
		return capitals[year/20]
	}

	fmt.Println(getCity(1191)) // Дублин
}
