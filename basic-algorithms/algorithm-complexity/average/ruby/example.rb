def average(items)
  sum = 0

  (0...items.size).each do |i|
    sum += items[i]
  end

  sum.to_f / items.size
end

items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28]
puts average(items) # 54.3
