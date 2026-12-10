package main

import "fmt"

func isPrime(n int) bool {
	if n < 2 {
		return false
	}

	for i := 2; i < n; i++ {
		if n%i == 0 {
			return false
		}
	}

	return true
}

func main() {
	fmt.Println(isPrime(1))  // false
	fmt.Println(isPrime(2))  // true
	fmt.Println(isPrime(15)) // false
	fmt.Println(isPrime(17)) // true
	fmt.Println(isPrime(97)) // true
}
