class KDTreeNode
  attr_accessor :obj, :dimension, :right, :left, :parent

  def initialize(obj, dimension, parent = nil)
    @obj = obj
    @dimension = dimension
    @right = nil
    @left = nil
    @parent = parent
  end

  def self.build_tree(points, depth, dimensions, parent = nil)
    dim = depth % dimensions.size

    return nil if points.empty?
    return KDTreeNode.new(points[0], dim, parent) if points.size == 1

    sorted = points.sort_by { |point| point[dimensions[dim]] }
    median = sorted.size / 2

    node = KDTreeNode.new(sorted[median], dim, parent)
    node.left = build_tree(sorted[0...median], depth + 1, dimensions, node)
    node.right = build_tree(sorted[(median + 1)..], depth + 1, dimensions, node)

    node
  end
end

points = [
  { 'x' => 1, 'y' => 2 },
  { 'x' => 3, 'y' => 4 },
  { 'x' => 5, 'y' => 6 },
  { 'x' => 7, 'y' => 8 },
]
tree = KDTreeNode.build_tree(points, 0, %w[x y])
puts "#{tree.obj['x']} #{tree.obj['y']}"
puts "#{tree.left.obj['x']} #{tree.left.obj['y']}"
puts "#{tree.right.obj['x']} #{tree.right.obj['y']}"
puts "#{tree.left.left.obj['x']} #{tree.left.left.obj['y']}"
