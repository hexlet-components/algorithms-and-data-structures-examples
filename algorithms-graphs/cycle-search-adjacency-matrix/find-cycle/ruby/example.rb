class Graph
  WHITE = 0
  GRAY = 1
  BLACK = 2

  attr_accessor :vertices, :size, :edges

  def initialize(vertices)
    @vertices = vertices
    @size = vertices.size
    @edges = Array.new(@size) { Array.new(@size, false) }
  end

  def add_edge(value1, value2)
    row = @vertices.index(value1)
    column = @vertices.index(value2)

    raise 'One or both vertices not found' if row.nil? || column.nil?

    @edges[row][column] = true
  end

  def find_cycle
    colors = Array.new(@size, WHITE)

    @size.times do |i|
      result = visit(i, colors)

      return result.reverse if result # чтобы путь шел по порядку
    end

    nil # цикла нет
  end

  private

  def visit(i, colors)
    return [@vertices[i]] if colors[i] == GRAY # старт цикла
    return nil if colors[i] == BLACK

    colors[i] = GRAY

    @size.times do |j|
      next unless @edges[i][j]

      result = visit(j, colors)

      next if result.nil?

      # замкнуть цикл, если мы вернулись к стартовой вершине
      return result if result[0] == @vertices[i]

      return result + [@vertices[i]]
    end

    colors[i] = BLACK

    nil
  end
end

graph = Graph.new(%w[0 1 2 3 4 5 6])
graph.add_edge('0', '1')
graph.add_edge('1', '2')
graph.add_edge('1', '5')
graph.add_edge('2', '3')
graph.add_edge('2', '4')
graph.add_edge('5', '6')
graph.add_edge('6', '0')

cycle = graph.find_cycle # ['1', '5', '6', '0']
puts cycle.join(',')
