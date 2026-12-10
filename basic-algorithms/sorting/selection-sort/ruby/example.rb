def selection_sort(items)
  (0...items.size - 1).each do |i|
    index_min = i

    ((i + 1)...items.size).each do |j|
      index_min = j if items[j] < items[index_min]
    end

    temporary = items[i]
    items[i] = items[index_min]
    items[index_min] = temporary
  end
end

items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2]
selection_sort(items)
puts items.inspect
