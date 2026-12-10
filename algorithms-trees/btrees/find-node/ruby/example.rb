class BTreeNode
  attr_accessor :leaf, :keys, :parent, :children

  def initialize(value, parent = nil)
    @leaf = false # Флаг, который показывает, что текущий узел является листовым
    @keys = [value] # Массив ключей (полезной нагрузки) узла
    @parent = parent # Ссылка на родителя
    @children = [] # Массив дочерних узлов
  end

  def find_node(value)
    node = self

    while node # Проходимся по всем узлам
      next_node = nil

      node.keys.each_with_index do |key, i| # Проверяем ключи
        return node if value == key

        if value < key
          return nil if node.leaf || i >= node.children.size

          next_node = node.children[i]
          break
        end

        if i == node.keys.size - 1 && !node.leaf
          return nil if i + 1 >= node.children.size

          next_node = node.children[i + 1]
        end
      end

      node = next_node
    end

    nil
  end
end

root = BTreeNode.new(20)
root.keys = [20, 40]
[[5, 10], [25, 30], [45, 50]].each do |keys|
  child = BTreeNode.new(keys.first, root)
  child.keys = keys
  child.leaf = true
  root.children << child
end
[20, 30, 35, 1, 50, 60].each do |value|
  puts(root.find_node(value).nil? ? 0 : 1)
end
