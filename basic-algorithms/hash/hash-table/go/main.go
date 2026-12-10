package main

import (
	"fmt"
	"reflect"
)

type Pair struct {
	Key   string
	Value any
}

type HashTable struct {
	table []*LinkedList
	count int
}

func (h *HashTable) hash(s string) int {
	k := 65537
	m := 1 << 20

	result := 0
	power := 1

	for _, char := range s {
		result = (result + power*int(char)) % m
		power = (power * k) % m
	}

	return result
}

func (h *HashTable) calculateIndex(table []*LinkedList, key string) int {
	return h.hash(key) % len(table)
}

func (h *HashTable) rebuildTableIfNeed() {
	if len(h.table) == 0 {
		h.table = make([]*LinkedList, 128)

		return
	}

	loadFactor := float64(h.count) / float64(len(h.table))

	if loadFactor < 0.8 {
		return
	}

	newTable := make([]*LinkedList, len(h.table)*2)

	for _, list := range h.table {
		if list == nil {
			continue
		}

		for current := list.Head; current != nil; current = current.Next {
			pair := current.Value.(Pair)
			newIndex := h.calculateIndex(newTable, pair.Key)

			if newTable[newIndex] == nil {
				newTable[newIndex] = &LinkedList{}
			}

			newTable[newIndex].Append(pair)
		}
	}

	h.table = newTable
}

func (h *HashTable) Set(key string, value any) {
	h.rebuildTableIfNeed()

	index := h.calculateIndex(h.table, key)

	if h.table[index] == nil {
		h.table[index] = &LinkedList{}
	}

	for node := h.table[index].Head; node != nil; node = node.Next {
		pair := node.Value.(Pair)
		if pair.Key == key {
			node.Value = Pair{Key: key, Value: value}
			return
		}
	}

	h.table[index].Append(Pair{Key: key, Value: value})
	h.count++
}

func (h *HashTable) Get(key string) any {
	if len(h.table) == 0 {
		return nil
	}
	index := h.calculateIndex(h.table, key)

	if h.table[index] == nil {
		return nil
	}

	for current := h.table[index].Head; current != nil; current = current.Next {
		pair := current.Value.(Pair)

		if pair.Key == key {
			return pair.Value
		}
	}

	return nil
}

func main() {
	table := HashTable{}
	for i := 0; i < 150; i++ {
		table.Set(fmt.Sprintf("key%d", i), i)
	}
	table.Set("key7", 700)
	fmt.Println(table.Get("key7"))   // 700
	fmt.Println(table.Get("key42"))  // 42
	fmt.Println(table.Get("key149")) // 149
	if table.Get("missing") == nil {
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
