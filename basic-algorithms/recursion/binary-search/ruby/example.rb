def binary_search(items, value)
  left = 0
  right = items.size - 1

  while left <= right
    middle = (left + right) / 2

    return middle if value == items[middle]

    if value < items[middle]
      right = middle - 1
    else
      left = middle + 1
    end
  end

  -1
end

items = [-3, -1, 1, 3, 5, 7, 9, 11]
puts binary_search(items, 100) # => -1
puts binary_search(items, -1) # => 1
puts binary_search(items, 7) # => 5
