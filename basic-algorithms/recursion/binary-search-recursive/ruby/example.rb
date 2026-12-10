def binary_search(items, value, left, right)
  return -1 if left > right

  middle = (left + right) / 2

  return middle if value == items[middle]

  return binary_search(items, value, left, middle - 1) if value < items[middle]

  binary_search(items, value, middle + 1, right)
end

items = [-3, -1, 1, 3, 5, 7, 9, 11]
puts binary_search(items, 100, 0, items.size - 1) # => -1
puts binary_search(items, -1, 0, items.size - 1) # => 1
puts binary_search(items, 7, 0, items.size - 1) # => 5
