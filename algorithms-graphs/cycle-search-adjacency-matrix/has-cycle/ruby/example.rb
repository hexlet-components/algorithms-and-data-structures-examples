def has_cycle(graph)
  state = Array.new(graph.length, 0)
  visit = lambda do |vertex|
    return true if state[vertex] == 1
    return false if state[vertex] == 2

    state[vertex] = 1
    return true if graph[vertex].any? { |next_vertex| visit.call(next_vertex) }

    state[vertex] = 2
    false
  end
  graph.each_index.any? { |vertex| state[vertex] == 0 && visit.call(vertex) }
end

rows = [[has_cycle([[1, 2], [3], [3], []]) ? 1 : 0], [has_cycle([[1, 2], [3], [3], [0]]) ? 1 : 0]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "0\n1"
