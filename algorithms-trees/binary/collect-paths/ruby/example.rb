class BinaryTreeNode
  attr_accessor :left, :right, :parent, :value

  def initialize(value, parent = nil)
    @left = nil # ссылка на левый дочерний узел
    @right = nil # ссылка на правый дочерний
    @parent = parent # ссылка на родителя
    @value = value # полезная нагрузка
  end
end

def collect_paths(node, path = [])
  return [] if node.nil?

  next_path = path + [node.value]
  return [next_path] if node.left.nil? && node.right.nil?

  collect_paths(node.left, next_path) + collect_paths(node.right, next_path)
end

root = BinaryTreeNode.new(8)
root.left = BinaryTreeNode.new(3, root)
root.right = BinaryTreeNode.new(10, root)
root.left.left = BinaryTreeNode.new(1, root.left)
root.left.right = BinaryTreeNode.new(6, root.left)

paths = collect_paths(root)
paths.each { |path| puts path.join(' ') }
