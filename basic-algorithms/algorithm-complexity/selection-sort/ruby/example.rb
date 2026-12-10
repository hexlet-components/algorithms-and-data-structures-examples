def selection_sort(items)
  (0...items.size - 1).each do |i|
    index_min = i

    ((i + 1)...items.size).each do |j|
      index_min = j if items[j] < items[index_min]
    end

    items[i], items[index_min] = items[index_min], items[i]
  end
end

items = [86, 66, 44, 77, 56, 64, 76, 39, 32, 93, 33, 54, 63, 96, 5, 41, 20, 58, 55, 28]
selection_sort(items)
puts items.join(' ')
