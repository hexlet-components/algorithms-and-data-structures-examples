def shortest_path(graph, start, goal)
  parent = Array.new(graph.length, -1)
  queue = [start]
  parent[start] = start
  head = 0
  while head < queue.length
    vertex = queue[head]
    head += 1
    graph[vertex].each do |next_vertex|
      next unless parent[next_vertex] == -1

      parent[next_vertex] = vertex
      queue << next_vertex
    end
  end
  return [] if parent[goal] == -1

  path = [goal]
  path << parent[path[-1]] until path[-1] == start
  path.reverse
end

graph = [[1, 2], [3], [3], [], []]
rows = [shortest_path(graph, 0, 3), [shortest_path(graph, 0, 4).length], shortest_path(graph, 2, 2)]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "0,1,3\n0\n2"
