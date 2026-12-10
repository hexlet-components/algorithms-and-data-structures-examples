class Vertex
  attr_accessor :value, :adjacent_vertices

  def initialize(value)
    @value = value
    @adjacent_vertices = []
  end

  def add_link(vertex)
    return if linked?(vertex)

    @adjacent_vertices.push(vertex)
    vertex.adjacent_vertices.push(self)
  end

  def linked?(vertex)
    @adjacent_vertices.include?(vertex)
  end
end

class Graph
  attr_accessor :vertices

  def initialize
    @vertices = []
  end

  def get_vertex(value)
    @vertices.find { |vertex| vertex.value == value }
  end

  def add_vertex(value)
    @vertices.push(Vertex.new(value)) if get_vertex(value).nil?
  end

  def add_edge(value1, value2)
    vertex1 = get_vertex(value1)
    vertex2 = get_vertex(value2)

    vertex1.add_link(vertex2) if vertex1 && vertex2
  end

  def recursive_depth_first_search(current, finish, visited, routes)
    visited.push(current)

    if current == finish
      routes.push(visited.join('-'))
    else
      neighbours = get_vertex(current).adjacent_vertices

      neighbours.each do |neighbour|
        recursive_depth_first_search(neighbour.value, finish, visited, routes) unless visited.include?(neighbour.value)
      end
    end

    visited.pop
  end

  def dfs(start, finish)
    visited = []
    routes = []

    recursive_depth_first_search(start, finish, visited, routes)

    routes
  end
end

graph = Graph.new

graph.add_vertex('Москва')
graph.add_vertex('Санкт Петербург')
graph.add_vertex('Калининград')
graph.add_vertex('Омск')
graph.add_vertex('Новосибирск')
graph.add_vertex('Якутск')

graph.add_edge('Санкт Петербург', 'Калининград')
graph.add_edge('Калининград', 'Москва')
graph.add_edge('Калининград', 'Якутск')
graph.add_edge('Москва', 'Якутск')
graph.add_edge('Москва', 'Омск')
graph.add_edge('Москва', 'Новосибирск')
graph.add_edge('Омск', 'Новосибирск')

puts graph.dfs('Новосибирск', 'Калининград').join(', ')
