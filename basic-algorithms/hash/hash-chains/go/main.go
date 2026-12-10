package main

import (
	"fmt"
	"reflect"
)

type Pair struct {
	Key   any
	Value any
}

var capitals = make([]*LinkedList, 100)

func setCapital(year int, city string) {
	index := year % len(capitals)

	if capitals[index] == nil {
		capitals[index] = &LinkedList{}
	}

	capitals[index].Append(Pair{Key: year, Value: city})
}

func getCapital(year int) any {
	index := year % len(capitals)

	if capitals[index] == nil {
		return nil
	}

	for current := capitals[index].Head; current != nil; current = current.Next {
		pair := current.Value.(Pair)

		if pair.Key == year {
			return pair.Value
		}
	}

	return nil
}

func main() {
	setCapital(881, "Вена")
	setCapital(1237, "Берлин")
	setCapital(1323, "Вильнюс")
	setCapital(1614, "Тирана")
	setCapital(1167, "Копенгаген")
	setCapital(963, "Люксембург")
	setCapital(1067, "Минск")
	setCapital(1191, "Дублин")
	setCapital(1275, "Амстердам")
	setCapital(752, "Ватикан")
	setCapital(1786, "Рейкьявик")
	setCapital(1200, "Варшава")
	setCapital(1872, "Будапешт")
	setCapital(856, "Мадрид")
	setCapital(1147, "Москва")
	fmt.Println(getCapital(1167)) // Копенгаген
	fmt.Println(getCapital(1067)) // Минск
	fmt.Println(getCapital(1191)) // Дублин
	if getCapital(1999) == nil {
		fmt.Println("none") // none
	}
}

type LinkedListNode struct {
	Value any
	Next  *LinkedListNode
}

type LinkedList struct {
	Head *LinkedListNode
}

func (list *LinkedList) Add(value any) {
	list.Head = &LinkedListNode{Value: value, Next: list.Head}
}

func (list *LinkedList) Insert(index int, value any) {
	if list.Head == nil {
		list.Head = &LinkedListNode{Value: value, Next: nil}
	} else if index == 0 {
		list.Add(value)
	} else {
		current := list.Head

		for current.Next != nil && index > 1 {
			current = current.Next
			index--
		}

		current.Next = &LinkedListNode{Value: value, Next: current.Next}
	}
}

func (list *LinkedList) Contains(value any) bool {
	current := list.Head

	for current != nil {
		// значением узла бывает срез, а срез оператором == не сравнивается
		if reflect.DeepEqual(current.Value, value) {
			return true
		}

		current = current.Next
	}

	return false
}

func (list *LinkedList) Length() int {
	result := 0
	current := list.Head

	for current != nil {
		result++
		current = current.Next
	}

	return result
}

func (list *LinkedList) Remove() any {
	if list.Head == nil {
		return nil
	}

	value := list.Head.Value
	list.Head = list.Head.Next

	return value
}

func (list *LinkedList) RemoveAt(index int) any {
	if list.Head == nil {
		return nil
	} else if index == 0 || list.Head.Next == nil {
		return list.Remove()
	} else {
		current := list.Head

		for current.Next.Next != nil && index > 1 {
			current = current.Next
			index--
		}

		value := current.Next.Value
		current.Next = current.Next.Next

		return value
	}
}

func (list *LinkedList) Append(value any) {
	list.Insert(list.Length(), value)
}
