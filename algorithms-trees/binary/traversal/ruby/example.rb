class BinaryTreeNode
  attr_accessor :left, :right, :parent, :value

  def initialize(value, parent = nil)
    @left = nil # ссылка на левый дочерний узел
    @right = nil # ссылка на правый дочерний
    @parent = parent # ссылка на родителя
    @value = value # полезная нагрузка
  end

  def traverse_recursive(node)
    return if node.nil?

    puts "node = #{node.value}"

    traverse_recursive(node.left)
    traverse_recursive(node.right)
  end

  def traverse_with_stack
    stack = [self]

    until stack.empty?
      current_node = stack.pop

      puts "node = #{current_node.value}"

      stack.push(current_node.right) if current_node.right
      stack.push(current_node.left) if current_node.left
    end
  end

  def traverse_with_queue
    queue = [self]

    until queue.empty?
      current_node = queue.shift

      puts "node = #{current_node.value}"

      queue.push(current_node.left) if current_node.left
      queue.push(current_node.right) if current_node.right
    end
  end
end

root = BinaryTreeNode.new(8)
root.left = BinaryTreeNode.new(3, root)
root.right = BinaryTreeNode.new(10, root)
root.left.left = BinaryTreeNode.new(1, root.left)
root.left.right = BinaryTreeNode.new(6, root.left)

puts 'recursive'
root.traverse_recursive(root)
puts 'stack'
root.traverse_with_stack
puts 'queue'
root.traverse_with_queue
