class BTreeNode
  attr_accessor :leaf, :keys, :parent, :children

  def initialize(value, parent = nil)
    @leaf = false # Флаг, который показывает, что текущий узел является листовым
    @keys = [value] # Массив ключей (полезной нагрузки) узла
    @parent = parent # Ссылка на родителя
    @children = [] # Массив дочерних узлов
  end
end

def trace_search(node, value)
  until node.nil?
    index = 0
    index += 1 while index < node.keys.size && node.keys[index] < value
    puts "#{node.keys.join(',')} #{index}"
    return true if index < node.keys.size && node.keys[index] == value
    return false if node.leaf

    node = node.children[index]
  end
  false
end

root = BTreeNode.new(20)
root.keys = [20, 40]
[[5, 10], [25, 30], [45, 50]].each do |keys|
  child = BTreeNode.new(keys.first, root)
  child.keys = keys
  child.leaf = true
  root.children << child
end
found30 = trace_search(root, 30)
puts(found30 ? 1 : 0)
found35 = trace_search(root, 35)
puts(found35 ? 1 : 0)
