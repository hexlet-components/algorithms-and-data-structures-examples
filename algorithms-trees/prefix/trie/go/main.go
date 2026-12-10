package main

import "fmt"

type Trie struct {
	Key      rune
	Children map[rune]*Trie
	Parent   *Trie
	End      bool
}

func NewTrie(key rune, parent *Trie) *Trie {
	return &Trie{Key: key, Children: map[rune]*Trie{}, Parent: parent}
}

func (trie *Trie) Word() string {
	output := []rune{}

	for node := trie; node.Parent != nil; node = node.Parent {
		output = append([]rune{node.Key}, output...)
	}

	return string(output)
}

func (trie *Trie) Contains(word string) bool {
	node := trie

	for _, char := range word {
		if node.Children[char] == nil {
			return false
		}

		node = node.Children[char]
	}

	return node.End
}

func (trie *Trie) Insert(word string) {
	node := trie
	letters := []rune(word)

	for i, char := range letters {
		if node.Children[char] == nil {
			node.Children[char] = NewTrie(char, node)
		}

		node = node.Children[char]

		if i == len(letters)-1 {
			node.End = true
		}
	}
}

func (trie *Trie) Remove(word string) {
	trie.removeFrom([]rune(word), 0)
}

func (trie *Trie) removeFrom(letters []rune, index int) bool {
	if index == len(letters) {
		if !trie.End {
			return false
		}

		trie.End = false

		return len(trie.Children) == 0
	}

	child := trie.Children[letters[index]]

	if child == nil {
		return false
	}

	if child.removeFrom(letters, index+1) {
		delete(trie.Children, letters[index])

		return !trie.End && len(trie.Children) == 0
	}

	return false
}

func (trie *Trie) FindPrefix(prefix string) *Trie {
	node := trie
	for _, char := range prefix {
		if node.Children[char] == nil {
			return nil
		}
		node = node.Children[char]
	}
	return node
}

func main() {
	trie := NewTrie(0, nil)
	trie.Insert("car")
	trie.Insert("cart")
	flag := func(value bool) int {
		if value {
			return 1
		}
		return 0
	}
	fmt.Println(trie.FindPrefix("ca").Word())
	fmt.Println(trie.FindPrefix("car").Word())
	fmt.Println(flag(trie.Contains("ca")), flag(trie.Contains("car")), flag(trie.Contains("cart")))
	trie.Remove("car")
	trie.Remove("dog")
	fmt.Println(flag(trie.Contains("car")), flag(trie.Contains("cart")))
	fmt.Println(trie.FindPrefix("cart").Word())
}
