def dfs_order(graph, start)
  stack = [start]
  seen = {}
  order = []
  until stack.empty?
    vertex = stack.pop
    next if seen[vertex]

    seen[vertex] = true
    order << vertex
    stack.concat(graph[vertex].reverse)
  end
  order
end

graph = [[1, 2], [2], [0], []]
rows = [dfs_order(graph, 0), dfs_order(graph, 3)]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "0,1,2\n3"
