def bfs(map, from_row, from_column, to_row, to_column)
  pack = ->(row, column) { "#{row}:#{column}" }
  unpack = ->(cell) { cell.split(':').map(&:to_i) }

  visited = Set.new

  valid_neighbour = lambda do |row, column|
    return false if row.negative? || row >= map.size
    return false if column.negative? || column >= map[row].size
    return false if visited.include?(pack.call(row, column))

    map[row][column].zero?
  end

  initial_cell = pack.call(from_row, from_column)
  step = { initial_cell => [initial_cell] }
  visited.add(initial_cell)

  until step.empty?
    next_step = {}

    try_add_cell = lambda do |row, column, path|
      next unless valid_neighbour.call(row, column)

      cell = pack.call(row, column)
      next_step[cell] = path + [cell]
      visited.add(cell)
    end

    step.each do |cell, path|
      row, column = unpack.call(cell)

      return path if row == to_row && column == to_column

      try_add_cell.call(row - 1, column, path)
      try_add_cell.call(row + 1, column, path)
      try_add_cell.call(row, column - 1, path)
      try_add_cell.call(row, column + 1, path)
    end

    step = next_step
  end

  nil # если путь не найден
end

map = [
  [0, 0, 0, 0, 0, 0, 0, 0],
  [0, 0, 0, 0, 0, 0, 0, 0],
  [0, 0, 1, 1, 1, 0, 0, 0],
  [0, 0, 0, 0, 1, 0, 0, 0],
  [0, 0, 0, 0, 1, 1, 1, 1],
  [0, 0, 0, 0, 0, 0, 0, 0],
  [0, 0, 0, 0, 0, 0, 0, 0],
  [0, 0, 0, 0, 0, 0, 0, 0],
]

puts bfs(map, 5, 3, 2, 6).join(' ')
