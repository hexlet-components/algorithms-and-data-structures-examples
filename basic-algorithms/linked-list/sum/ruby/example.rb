def sum(items)
  result = 0

  (0...items.size).each do |i|
    result += items[i]
  end

  result
end

puts sum([1, 2, 3, 4]) # 10
