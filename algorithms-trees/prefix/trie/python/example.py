class Trie:
    def __init__(self, key: str, parent: Trie | None = None) -> None:
        self.key = key
        self.children: dict[str, Trie] = {}
        self.parent = parent
        self.end = False

    def get_word(self) -> str:
        output = []
        node = self
        while node.parent is not None:
            output.insert(0, node.key)
            node = node.parent
        return "".join(output)

    def contains(self, word: str) -> bool:
        node = self
        for char in word:
            if char in node.children:
                node = node.children[char]
            else:
                return False
        return node.end

    def insert(self, word: str) -> None:
        node = self
        for char in word:
            if char not in node.children:
                node.children[char] = Trie(char, node)
            node = node.children[char]
        node.end = True

    def remove(self, word: str) -> None:
        node = self

        def find_word(node: Trie, word: str, index: int) -> bool:
            if index == len(word):
                if not node.end:
                    return False
                node.end = False
                return len(node.children) == 0
            if word[index] not in node.children:
                return False
            if find_word(node.children[word[index]], word, index + 1):
                del node.children[word[index]]
                return not node.end and len(node.children) == 0
            return False

        find_word(node, word, 0)

    def find_prefix(self, prefix: str) -> Trie | None:
        node = self
        for char in prefix:
            if char not in node.children:
                return None
            node = node.children[char]
        return node


trie = Trie("")
trie.insert("car")
trie.insert("cart")
prefix_ca = trie.find_prefix("ca")
assert prefix_ca is not None
print(prefix_ca.get_word())
prefix_car = trie.find_prefix("car")
assert prefix_car is not None
print(prefix_car.get_word())
print(int(trie.contains("ca")), int(trie.contains("car")), int(trie.contains("cart")))
trie.remove("car")
trie.remove("dog")
print(int(trie.contains("car")), int(trie.contains("cart")))
prefix_cart = trie.find_prefix("cart")
assert prefix_cart is not None
print(prefix_cart.get_word())
