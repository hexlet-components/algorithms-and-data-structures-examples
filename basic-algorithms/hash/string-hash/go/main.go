package main

import "fmt"

func hash(s string) int {
	k := 65537
	m := 1 << 20

	result := 0
	kI := 1

	for _, char := range s {
		result = (result + kI*int(char)) % m
		kI = (kI * k) % m
	}

	return result
}

func main() {
	fmt.Println(hash("Мадрид")) // 792876
	fmt.Println(hash("Москва")) // 399671
	fmt.Println(hash("Минск"))  // 857356
}
