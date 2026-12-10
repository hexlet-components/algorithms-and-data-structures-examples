def reduce_rows(matrix)
  bound = 0
  matrix.each do |row|
    minimum = row.select { |value| value >= 0 }.min
    bound += minimum
    row.map! { |value| value >= 0 ? value - minimum : value }
  end
  bound
end

matrix = [[-1, 2, 7], [3, -1, 4], [5, 6, -1]]
bound = reduce_rows(matrix)
rows = [[bound], matrix[0]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "10\n-1,0,5"
