class Node
  attr_accessor :matrix, :bound, :route

  def initialize(matrix, bound, route)
    @matrix = matrix
    @bound = bound
    @route = route
  end

  def self.clone_matrix(matrix)
    matrix.map(&:dup)
  end

  def self.sum_finites(values)
    values.select(&:finite?).sum
  end

  def self.row_mins(matrix)
    matrix.map(&:min)
  end

  def self.column_mins(matrix)
    matrix.transpose.map(&:min)
  end

  def self.reduce_rows(matrix, mins)
    matrix.each_with_index do |row, i|
      next unless mins[i].finite?

      row.each_index { |j| row[j] -= mins[i] }
    end
  end

  def self.reduce_columns(matrix, mins)
    matrix.each do |row|
      row.each_index do |j|
        row[j] -= mins[j] if mins[j].finite?
      end
    end
  end

  def self.reduce(matrix)
    row_mins = Node.row_mins(matrix)
    Node.reduce_rows(matrix, row_mins)

    column_mins = Node.column_mins(matrix)
    Node.reduce_columns(matrix, column_mins)

    Node.sum_finites(row_mins) + Node.sum_finites(column_mins)
  end

  def cell_with_max_penalty
    max_penalty = -Float::INFINITY
    cell = nil
    size = @matrix.size

    size.times do |row|
      size.times do |column|
        next unless @matrix[row][column].zero?

        row_min = Float::INFINITY
        column_min = Float::INFINITY

        size.times do |i|
          row_min = [row_min, @matrix[row][i]].min if @matrix[row][i].finite? && i != column
          column_min = [column_min, @matrix[i][column]].min if @matrix[i][column].finite? && i != row
        end

        penalty = row_min + column_min

        if max_penalty < penalty
          max_penalty = penalty
          cell = [row, column, max_penalty]
        end
      end
    end

    cell
  end
end

def find_next_start_city(edges, start_city)
  edges.index { |edge| edge[1] == start_city } || -1
end

def find_next_end_city(edges, end_city)
  edges.index { |edge| edge[0] == end_city } || -1
end

def close_edges(route)
  result = []
  edges = route.dup

  until edges.empty?
    length = 1
    start_city, end_city = edges.shift

    index = find_next_start_city(edges, start_city)

    while index != -1
      length += 1
      start_city = edges[index][0]
      edges.delete_at(index)
      index = find_next_start_city(edges, start_city)
    end

    index = find_next_end_city(edges, end_city)

    while index != -1
      length += 1
      end_city = edges[index][1]
      edges.delete_at(index)
      index = find_next_end_city(edges, end_city)
    end

    result.push([end_city, start_city]) if length >= 2
  end

  result
end

def make_children(min_node)
  row, column, left_penalty = min_node.cell_with_max_penalty

  left_matrix = Node.clone_matrix(min_node.matrix)
  left_matrix[row][column] = Float::INFINITY
  Node.reduce(left_matrix)
  left_child = Node.new(left_matrix, min_node.bound + left_penalty, min_node.route.dup)

  right_matrix = Node.clone_matrix(min_node.matrix)
  right_matrix[column][row] = Float::INFINITY

  right_matrix.each_index do |i|
    right_matrix[row][i] = Float::INFINITY
    right_matrix[i][column] = Float::INFINITY
  end

  right_route = min_node.route + [[row, column]]

  close_edges(right_route).each do |curr_row, curr_column|
    right_matrix[curr_row][curr_column] = Float::INFINITY
  end

  right_penalty = Node.reduce(right_matrix)
  right_child = Node.new(right_matrix, min_node.bound + right_penalty, right_route)

  [left_child, right_child]
end

def little(matrix)
  root_matrix = Node.clone_matrix(matrix)
  min_bound = Node.reduce(root_matrix)
  priority_queue = [Node.new(root_matrix, min_bound, [])]
  record = nil

  until priority_queue.empty?
    min_node = priority_queue.min_by(&:bound)
    priority_queue.delete(min_node)

    break if record && record[:length] <= min_node.bound

    if min_node.route.size == matrix.size - 2
      matrix.each_index do |row|
        matrix.each_index do |column|
          next unless min_node.matrix[row][column].finite?

          min_node.bound += min_node.matrix[row][column]
          min_node.route.push([row, column])
        end
      end

      record = { length: min_node.bound, route: min_node.route } if record.nil? || record[:length] > min_node.bound
    else
      priority_queue.concat(make_children(min_node))
    end
  end

  record
end

matrix = [
  [Float::INFINITY, 27, 43, 16, 30, 26],
  [7, Float::INFINITY, 16, 1, 30, 25],
  [20, 13, Float::INFINITY, 35, 5, 0],
  [21, 16, 25, Float::INFINITY, 18, 18],
  [12, 46, 27, 48, Float::INFINITY, 5],
  [23, 5, 5, 9, 5, Float::INFINITY],
]

record = little(matrix)
puts record[:length] # 63
puts record[:route].map { |from, to| "#{from}-#{to}" }.join(' ') # 0-3 1-0 4-5 2-4 3-2 5-1
