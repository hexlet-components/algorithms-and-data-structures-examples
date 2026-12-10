def path_cost(matrix, path)
  total = 0
  path.each_cons(2) do |from, to|
    weight = matrix[from][to]
    return -1 if weight.negative?

    total += weight
  end
  total
end

matrix = [[0, 4, -1], [-1, 0, 3], [-1, -1, 0]]
rows = [[path_cost(matrix, [0, 1, 2])], [path_cost(matrix, [2, 1, 0])]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "7\n-1"
