def sum(items)
  result = 0

  items.each do |item|
    result += item
  end

  result
end

puts sum([1, 2, 3, 4]) # => 10
