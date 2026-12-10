def greedy_value(weights, values, capacity)
  total = 0
  weights.zip(values).each do |weight, value|
    if weight <= capacity
      capacity -= weight
      total += value
    end
  end
  total
end

rows = [[greedy_value([10, 20, 30], [60, 100, 120], 50)], [100 + 120]]
output = rows.map { |row| row.join(",") }.join("\n")
puts output
raise "Unexpected result" unless output == "160\n220"
