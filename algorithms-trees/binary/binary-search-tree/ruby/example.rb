class BinaryTreeNode
  attr_accessor :left, :right, :parent, :value

  def initialize(value, parent = nil)
    @left = nil # ссылка на левый дочерний узел
    @right = nil # ссылка на правый дочерний
    @parent = parent # ссылка на родителя
    @value = value # полезная нагрузка
  end

  def find_node(value)
    node = self

    while node
      return node if value == node.value

      node = value < node.value ? node.left : node.right
    end

    nil
  end

  def insert_node(value)
    insert_node_into(value, self)
  end

  def remove_node(value)
    remove_node_from(value, self)
  end

  private

  def insert_node_into(value, parent_node)
    if value < parent_node.value
      if parent_node.left.nil?
        parent_node.left = BinaryTreeNode.new(value, parent_node)
      else
        insert_node_into(value, parent_node.left)
      end
    end

    if value > parent_node.value
      if parent_node.right.nil?
        parent_node.right = BinaryTreeNode.new(value, parent_node)
      else
        insert_node_into(value, parent_node.right)
      end
    end
  end

  def remove_node_from(value, node)
    return nil if node.nil?

    if value < node.value
      node.left = remove_node_from(value, node.left)

      return node
    end

    if value > node.value
      node.right = remove_node_from(value, node.right)

      return node
    end

    return node.right if node.left.nil?
    return node.left if node.right.nil?

    original = node
    node = node.right
    node = node.left while node.left

    node.right = remove_min(original.right)
    node.left = original.left

    node
  end

  def remove_min(node)
    return node.right if node.left.nil?

    node.left = remove_min(node.left)

    node
  end
end

def print_find(root, value)
  node = root.find_node(value)
  puts "find #{value} #{node.nil? ? 'null' : node.value}"
end

root = BinaryTreeNode.new(8)
[3, 10, 1, 6, 14, 4, 7, 13].each { |value| root.insert_node(value) }

print_find(root, 6)
print_find(root, 5)
print_find(root, 13)

puts 'remove 3'
root.remove_node(3)
print_find(root, 3)
print_find(root, 4)
print_find(root, 1)
print_find(root, 6)

puts 'remove 10'
root.remove_node(10)
print_find(root, 10)
print_find(root, 14)
print_find(root, 13)
