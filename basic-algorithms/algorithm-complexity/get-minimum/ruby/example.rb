def get_minimum(items)
  minimum = items[0]

  (1...items.size).each do |i|
    minimum = items[i] if minimum > items[i]
  end

  minimum
end

items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28]
puts get_minimum(items) # 5
