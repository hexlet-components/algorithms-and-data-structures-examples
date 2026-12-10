def priority(row, column, elapsed, goal_row, goal_column)
  remaining = (row - goal_row).abs + (column - goal_column).abs
  elapsed + remaining
end

rows = [[priority(0, 1, 2, 2, 2)], [priority(1, 2, 3, 2, 2)]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "5\n4"
