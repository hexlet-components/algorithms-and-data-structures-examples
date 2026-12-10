class Trie
  attr_accessor :key, :children, :parent, :end

  def initialize(key, parent = nil)
    @key = key
    @children = {}
    @parent = parent
    @end = false
  end

  def word
    output = []
    node = self

    while node.parent
      output.unshift(node.key)
      node = node.parent
    end

    output.join
  end

  def contains?(word)
    node = self

    word.each_char do |char|
      return false if node.children[char].nil?

      node = node.children[char]
    end

    node.end
  end

  def insert(word)
    node = self
    letters = word.chars

    letters.each_with_index do |char, i|
      node.children[char] = Trie.new(char, node) if node.children[char].nil?
      node = node.children[char]
      node.end = true if i == letters.size - 1
    end
  end

  def find_prefix(prefix)
    node = self
    prefix.each_char do |char|
      return nil unless node.children.key?(char)

      node = node.children[char]
    end
    node
  end

  def remove(word)
    remove_from(self, word.chars, 0)
  end

  private

  def remove_from(node, letters, index)
    if index == letters.size
      return false unless node.end

      node.end = false

      return node.children.empty?
    end

    child = node.children[letters[index]]

    return false if child.nil?

    if remove_from(child, letters, index + 1)
      node.children.delete(letters[index])

      return !node.end && node.children.empty?
    end

    false
  end
end

trie = Trie.new('')
trie.insert('car')
trie.insert('cart')
puts trie.find_prefix('ca').word
puts trie.find_prefix('car').word
flag = ->(value) { value ? 1 : 0 }
puts [trie.contains?('ca'), trie.contains?('car'), trie.contains?('cart')].map(&flag).join(' ')
trie.remove('car')
trie.remove('dog')
puts [trie.contains?('car'), trie.contains?('cart')].map(&flag).join(' ')
puts trie.find_prefix('cart').word
