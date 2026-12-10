def bubble_sort(items)
  (items.size - 1).downto(1) do |limit|
    (0...limit).each do |i|
      next if items[i] <= items[i + 1]

      temporary = items[i]
      items[i] = items[i + 1]
      items[i + 1] = temporary
    end
  end
end

items = [2, 3, 4, 3, 1, 2, 4, 5, 1, 2]
bubble_sort(items)
puts items.inspect # => [1, 1, 2, 2, 2, 3, 3, 4, 4, 5]
