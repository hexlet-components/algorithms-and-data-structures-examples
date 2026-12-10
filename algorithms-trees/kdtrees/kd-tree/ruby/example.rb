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

  # ось узла хранится номером, поэтому имя оси берется из списка измерений
  DIMENSIONS = %w[x y].freeze

  def insert_node(value)
    return if has_point?(value, self)

    insert_node_into(value, self)
  end

  def remove_node(value)
    remove_point(value, self)
  end

  def metric(point1, point2)
    Math.sqrt((point1['x'] - point2['x'])**2 + (point1['y'] - point2['y'])**2)
  end

  def nearest_search(point, node, best_nodes, max_nodes)
    return if node.nil? || max_nodes <= 0 # Достигнут конец дерева

    # Расстояние между искомой точкой и текущим узлом дерева
    own_distance = metric(point, node.obj)

    if best_nodes.size < max_nodes || own_distance < best_nodes.last[1]
      best_nodes.pop if best_nodes.size == max_nodes # Удаляем последний, если список лучших узлов заполнен

      best_nodes.push([node.obj, own_distance])
      best_nodes.sort_by! { |best| best[1] } # Сортируем список лучших узлов по расстоянию
    end

    axis = DIMENSIONS[node.dimension]

    # Расстояние до секущей линии узла. Если оно меньше худшего из найденных,
    # сосед ближе может лежать и во втором поддереве
    axis_distance = (point[axis] - node.obj[axis]).abs

    if point[axis] < node.obj[axis]
      best_child = node.left
      other_child = node.right
    else
      best_child = node.right
      other_child = node.left
    end

    nearest_search(point, best_child, best_nodes, max_nodes) # Рекурсивно ищем в ближайшем поддереве

    return unless best_nodes.size < max_nodes || axis_distance <= best_nodes.last[1]

    nearest_search(point, other_child, best_nodes, max_nodes) # Поиск в другом поддереве, если необходимо
  end

  private

  def insert_node_into(value, parent_node)
    axis = DIMENSIONS[parent_node.dimension]
    next_dimension = (parent_node.dimension + 1) % DIMENSIONS.size

    if value[axis] < parent_node.obj[axis]
      if parent_node.left.nil?
        parent_node.left = KDTreeNode.new(value, next_dimension, parent_node)
      else
        insert_node_into(value, parent_node.left)
      end

      return
    end

    if parent_node.right.nil?
      parent_node.right = KDTreeNode.new(value, next_dimension, parent_node)
    else
      insert_node_into(value, parent_node.right)
    end
  end

  def has_point?(value, node)
    return false if node.nil?
    return true if value['x'] == node.obj['x'] && value['y'] == node.obj['y']

    axis = DIMENSIONS[node.dimension]
    return has_point?(value, node.left) if value[axis] < node.obj[axis]
    return has_point?(value, node.right) if value[axis] > node.obj[axis]

    has_point?(value, node.left) || has_point?(value, node.right)
  end

  def find_min(node, dimension)
    return nil if node.nil?
    return node.left.nil? ? node : find_min(node.left, dimension) if node.dimension == dimension

    axis = DIMENSIONS[dimension]
    best = node
    [node.left, node.right].each do |child|
      candidate = find_min(child, dimension)
      best = candidate if candidate && candidate.obj[axis] < best.obj[axis]
    end
    best
  end

  def remove_point(value, node)
    return nil if node.nil?

    axis = DIMENSIONS[node.dimension]
    if value['x'] == node.obj['x'] && value['y'] == node.obj['y']
      if node.right
        replacement = find_min(node.right, node.dimension)
        node.obj = replacement.obj
        node.right = remove_point(replacement.obj, node.right)
      elsif node.left
        replacement = find_min(node.left, node.dimension)
        node.obj = replacement.obj
        node.right = remove_point(replacement.obj, node.left)
        node.left = nil
      else
        return nil
      end
    else
      node.left = remove_point(value, node.left) if value[axis] <= node.obj[axis]
      node.right = remove_point(value, node.right) if value[axis] >= node.obj[axis]
    end
    node.left.parent = node if node.left
    node.right.parent = node if node.right
    node
  end
end

points = [{ 'x' => 5, 'y' => 5 }, { 'x' => 3, 'y' => 4 }, { 'x' => 7, 'y' => 2 }, { 'x' => 6, 'y' => 8 },
          { 'x' => 8, 'y' => 6 }]
tree = KDTreeNode.build_tree(points, 0, %w[x y])
tree = tree.remove_node({ 'x' => 6, 'y' => 99 })
puts "#{tree.obj['x']} #{tree.obj['y']} #{tree.dimension}"
tree = tree.remove_node({ 'x' => 6, 'y' => 8 })
puts "#{tree.obj['x']} #{tree.obj['y']} #{tree.dimension}"
tree.insert_node({ 'x' => 6, 'y' => 1 })
best = []
tree.nearest_search({ 'x' => 6, 'y' => 0 }, tree, best, 1)
puts "#{best[0][0]['x']} #{best[0][0]['y']}"
