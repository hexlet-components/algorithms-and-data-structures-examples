class Graph
  attr_accessor :vertices, :size, :edges

  def initialize(vertices)
    @vertices = vertices
    @size = vertices.size
    @edges = Array.new(@size) { Array.new(@size) }
  end

  def add_edge(value1, value2, weight)
    row = @vertices.index(value1)
    column = @vertices.index(value2)

    @edges[row][column] = weight
    @edges[column][row] = weight
  end

  def tsp
    seen = Set.new
    min = nil

    bruteforce = lambda do |i, current|
      seen.add(i)

      if seen.size == @size
        weight = @edges[i][0]

        if weight
          route = current.add(@vertices[0], weight)
          min = route if min.nil? || min.weight > route.weight
        end
      else
        @edges[i].each_with_index do |weight, j|
          bruteforce.call(j, current.add(@vertices[j], weight)) if weight && !seen.include?(j)
        end
      end

      seen.delete(i)
    end

    bruteforce.call(0, Route.new([@vertices[0]], 0))

    min
  end
end

class Route
  attr_accessor :vertices, :weight

  def initialize(vertices, weight)
    @vertices = vertices
    @weight = weight
  end

  def add(vertex, inc_weight)
    Route.new(@vertices + [vertex], @weight + inc_weight)
  end
end

graph = Graph.new(%w[A B C D E])
graph.add_edge('A', 'B', 100)
graph.add_edge('A', 'C', 162)
graph.add_edge('A', 'D', 162)
graph.add_edge('A', 'E', 100)
graph.add_edge('B', 'C', 100)
graph.add_edge('B', 'D', 162)
graph.add_edge('B', 'E', 162)
graph.add_edge('C', 'D', 100)
graph.add_edge('C', 'E', 162)
graph.add_edge('D', 'E', 100)

route = graph.tsp
puts route.vertices.join(',')
puts route.weight
# #<Route
#   @vertices=['A', 'B', 'C', 'D', 'E', 'A'],
#   @weight=500
# >
