def astar(map, from_row, from_column, to_row, to_column)
  pack = ->(row, column) { "#{row}:#{column}" }
  unpack = ->(cell) { cell.split(':').map(&:to_i) }

  visited = Set.new

  valid_neighbour = lambda do |row, column|
    return false if row.negative? || row >= map.size
    return false if column.negative? || column >= map[row].size

    !visited.include?(pack.call(row, column))
  end

  min_distance = lambda do |from_row, from_column, to_row, to_column|
    Math.hypot(to_row - from_row, to_column - from_column)
  end

  priority_queue = [{
    priority: min_distance.call(from_row, from_column, to_row, to_column),
    elapsed: 0,
    cell: pack.call(from_row, from_column),
    path: [],
  }]

  until priority_queue.empty?
    top = priority_queue.min_by { |item| item[:priority] }
    priority_queue.delete(top)

    row, column = unpack.call(top[:cell])
    path = top[:path] + [top[:cell]]

    return path if row == to_row && column == to_column

    visited.add(top[:cell])

    try_add_cell = lambda do |next_row, next_column|
      next unless valid_neighbour.call(next_row, next_column)

      elapsed = top[:elapsed] + map[next_row][next_column]
      remaining = min_distance.call(next_row, next_column, to_row, to_column)

      priority_queue.push({
                            priority: elapsed + remaining,
                            elapsed: elapsed,
                            cell: pack.call(next_row, next_column),
                            path: path,
                          })
    end

    try_add_cell.call(row - 1, column)
    try_add_cell.call(row + 1, column)
    try_add_cell.call(row, column - 1)
    try_add_cell.call(row, column + 1)
  end

  nil
end

map = [
  [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
  [1, 1, 2, 2, 2, 2, 2, 2, 2, 1],
  [1, 1, 1, 999, 999, 999, 999, 2, 2, 1],
  [1, 1, 1, 1, 1, 3, 999, 2, 1, 1],
  [1, 1, 1, 1, 1, 3, 999, 1, 1, 3],
  [1, 1, 1, 1, 2, 3, 999, 1, 2, 3],
  [1, 1, 1, 1, 2, 3, 999, 1, 3, 4],
  [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
  [1, 1, 1, 1, 1, 3, 3, 1, 3, 4],
  [1, 1, 1, 1, 1, 1, 1, 1, 1, 4],
]

puts astar(map, 5, 4, 0, 9).join(' ') # 5:4 6:4 7:4 7:5 7:6 7:7 6:7 5:7 4:7 4:8 3:8 3:9 2:9 1:9 0:9
