class BinaryTreeNode
  attr_accessor :child1, :child2, :parent, :value

  def initialize(value, parent = nil)
    @child1 = nil
    @child2 = nil
    @parent = parent
    @value = value
  end
end

root = BinaryTreeNode.new('A')
root.child1 = BinaryTreeNode.new('B', root)
root.child2 = BinaryTreeNode.new('C', root)
root.child1.child1 = BinaryTreeNode.new('D', root.child1)
root.child1.child2 = BinaryTreeNode.new('E', root.child1)

path = []
node = root.child1.child2
until node.nil?
  path << node.value
  node = node.parent
end
puts path.join(' ')
