graph = [[1, 2], [3], [3], []]
degrees = graph.map(&:length)
rows = [[graph.length, degrees.sum], degrees]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "4,4\n2,1,1,0"
