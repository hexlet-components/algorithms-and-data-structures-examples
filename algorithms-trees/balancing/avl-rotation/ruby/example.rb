class AvlTreeNode
  attr_accessor :left, :right, :balance_factor, :height, :parent, :value

  def initialize(value, parent = nil)
    @left = nil # ссылка на левый дочерний узел
    @right = nil # ссылка на правый дочерний
    @balance_factor = 0 # показатель сбалансированности
    @height = 1 # высота поддерева с единственным узлом
    @parent = parent # ссылка на родителя
    @value = value # полезная нагрузка
  end
end

def height(node)
  node.nil? ? 0 : node.height
end

def update_node(node)
  node.height = 1 + [height(node.left), height(node.right)].max
  node.balance_factor = height(node.left) - height(node.right)
end

def rotate_right(node)
  pivot = node.left
  parent = node.parent
  node.left = pivot.right
  node.left.parent = node unless node.left.nil?
  pivot.right = node
  pivot.parent = parent
  node.parent = pivot

  unless parent.nil?
    if parent.left.equal?(node)
      parent.left = pivot
    else
      parent.right = pivot
    end
  end

  update_node(node)
  update_node(pivot)
  pivot
end

root = AvlTreeNode.new(40)
root.left = AvlTreeNode.new(20, root)
root.right = AvlTreeNode.new(50, root)
root.left.left = AvlTreeNode.new(10, root.left)
root.left.right = AvlTreeNode.new(30, root.left)
root.left.left.left = AvlTreeNode.new(5, root.left.left)

update_node(root.left.left)
update_node(root.left)
update_node(root)
puts "#{root.value} #{root.balance_factor}"

root = rotate_right(root)
puts "#{root.value} #{root.balance_factor}"
puts "#{root.right.left.value} #{root.right.left.parent.value}"
