def verify_tour(matrix, tour, limit)
  n = matrix.length
  return false unless tour.length == n + 1 && tour[0] == tour[n]

  seen = {}
  total = 0
  n.times do |i|
    from, to = tour[i], tour[i + 1]
    return false unless from.between?(0, n - 1) && to.between?(0, n - 1) && !seen[from]

    seen[from] = true
    return false if matrix[from][to].negative?

    total += matrix[from][to]
  end
  total <= limit
end

matrix = [[0, 10, 15, 20], [10, 0, 35, 25], [15, 35, 0, 30], [20, 25, 30, 0]]
rows = [[verify_tour(matrix, [0, 1, 3, 2, 0], 80) ? 1 : 0], [verify_tour(matrix, [0, 1, 3, 2, 0], 79) ? 1 : 0],
        [verify_tour(matrix, [0, 1, 0, 2, 0], 80) ? 1 : 0]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "1\n0\n0"
